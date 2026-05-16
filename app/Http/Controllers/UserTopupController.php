<?php

namespace App\Http\Controllers;

use App\Models\AadhaarValidations;
use App\Models\AadhaarVerifications;
use App\Models\BankIfscVerification;
use App\Models\BankMobileUpi;
use App\Models\BankMobileUpiAdvance;
use App\Models\BankUpiVerification;
use App\Models\BankVerification;
use App\Models\BankVerificationPennyDrop;
use App\Models\BankVerificationPennyLess;
use App\Models\CompanyVerifications;
use App\Models\DinVerifications;
use App\Models\FastagVerifications;
use App\Models\GstinVerifications;
use App\Models\LicenseVerifications;
use App\Models\PanAdhaarLink;
use App\Models\PanAdvanceVerifications;
use App\Models\PancardLiteVerification;
use App\Models\PancardVerifications;
use App\Models\PanDobVerifications;
use App\Models\PanLinkedVerifications;
use App\Models\PanMaskedVerifications;
use App\Models\RcBookVerifications;
use App\Models\RcEngineVerifications;
use App\Models\RcMobilelVerifications;
use App\Models\RcSpecialVerifications;
use App\Models\UserTopup;
use App\Models\VoterVerifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserTopupsExport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
class UserTopupController extends Controller
{

    public function cashfreeWebhook(Request $request)
    {
        Log::info('Cashfree Webhook Data', $request->all());

        $data = $request->all();

        $orderId = $data['data']['order']['order_id'] ?? null;
        $paymentStatus = $data['data']['payment']['payment_status'] ?? null;
        $paymentId = $data['data']['payment']['cf_payment_id'] ?? null;

        if (!$orderId) {
            return response()->json(['status' => false, 'message' => 'Order ID missing']);
        }

        // ✅ DB se order find karo
        $topup = UserTopup::where('rzo_id', $orderId)->first();

        if (!$topup) {
            Log::error('Order not found', ['rzo_id' => $orderId]);
            return response()->json(['status' => false, 'message' => 'Order not found']);
        }

        // ✅ Duplicate webhook protection
        if ($topup->status === 'success') {
            return response()->json(['status' => true]);
        }

        // ✅ Status handle karo
        if ($paymentStatus === 'SUCCESS') {

            DB::beginTransaction();

            try {
                $topup->status = 'success';
                $topup->rzp_id = $paymentId;
                $topup->save();

                // ✅ Wallet update
                $user = $topup->user;
                $user->wallet += $topup->amount;
                $user->save();

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Webhook Error', ['error' => $e->getMessage()]);
                return response()->json(['status' => false]);
            }
        } elseif ($paymentStatus === 'FAILED') {

            $topup->status = 'failed';
            $topup->payment_id = $paymentId;
            $topup->save();
        } else {
            // pending / user_dropped
            $topup->status = 'pending';
            $topup->payment_id = $paymentId;
            $topup->save();
        }

        return response()->json(['status' => true]);
    }


    private function createcashfree($amount, $customer_phone, $customer_email, $customer_id)
    {
        // Validate inputs
        if (empty($amount) || empty($customer_phone) || empty($customer_email) || empty($customer_id)) {
            Log::error('Cashfree: Missing input parameters', compact('amount', 'customer_phone', 'customer_email', 'customer_id'));
            return false;
        }

        if (!is_numeric($amount) || $amount <= 0) {
            Log::error('Cashfree: Invalid amount', ['amount' => $amount]);
            return false;
        }

        $keyId = env('CASHFREE_KEY');
        $keySecret = env('CASHFREE_SECRET');
        try {
            $response = Http::withHeaders([
                'accept' => 'application/json',
                'content-type' => 'application/json',
                'x-api-version' => '2023-08-01',
                'x-client-id' => $keyId,
                'x-client-secret' => $keySecret,
            ])->post('https://sandbox.cashfree.com/pg/orders', [
                'customer_details' => [
                    'customer_id' => $customer_id,
                    'customer_email' => $customer_email,
                    'customer_phone' => $customer_phone,
                ],
                'order_amount' => round($amount, 2),
                'order_currency' => 'INR',
            ]);

            if ($response->successful()) {
                return $response->json(); // Return the raw decoded array
            } else {
                Log::error('Cashfree API Error', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Cashfree Exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    public function add_amount(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        $amount =  $request->amount;
        $cashfreeData = $this->createcashfree($amount, $user->phone_number, $user->email, 'user_' . $user->id);

        if (!$cashfreeData || empty($cashfreeData['order_id']) || empty($cashfreeData['payment_session_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create Cashfree order'
            ], 500);
        }

        $topup = UserTopup::create([
            'user_id'   => $user->id,
            'order_id'  => 'TOPUP' . time(),
            'invoice_id' => 'INV' . time(),
            'rzo_id'   => $cashfreeData['order_id'],
            'amount'    => $amount,
            'status'    => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'order_id' => $cashfreeData['order_id'],
            'payment_session_id' => $cashfreeData['payment_session_id'],
            'message' => 'Cashfree order created successfully'
        ], 200);

        // Simulate payment processing with random status
        // $statuses = ['success', 'pending', 'success', 'success'];
        // $status = $statuses[array_rand($statuses)];

        // $topup = UserTopup::create([
        //     'user_id'   => $user->id,
        //     'order_id'  => 'TOPUP' . time(),
        //     'invoice_id' => 'INV' . time(),
        //     'amount'    => $request->amount,
        //     'status'    => $status,
        // ]);

        // $message = '';

        // if ($status === 'success') {
        //     $user->wallet += $request->amount;
        //     $user->save();

        //     $message = '₹' . $topup->amount . ' successfully added to your wallet';
        // } elseif ($status === 'pending') {
        //     $message = '₹' . $topup->amount . ' topup is pending, please wait for confirmation';
        // } else {
        //     $message = '₹' . $topup->amount . ' topup failed, amount not added to wallet';
        // }
        // return response()->json([
        //     'status' => true,
        //     'message'       => $message,
        // ]);
    }
    public function user_wallet(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $userId = $user->id;


        $aadhaarCollection = collect()
            ->concat(AadhaarVerifications::where('user_id', $userId)->get())
            ->concat(AadhaarValidations::where('user_id', $userId)->get());

        $aadhaarCount = $aadhaarCollection->count();
        $aadhaarFees  = $aadhaarCollection->sum(fn($item) => (float) $item->fees);
        $aadhaarAvg   = $aadhaarCount > 0 ? $aadhaarFees / $aadhaarCount : 0;

        $panCollection = collect()
            ->concat(PancardLiteVerification::where('user_id', $userId)->get())
            ->concat(PanAdhaarLink::where('user_id', $userId)->get())
            ->concat(PancardVerifications::where('user_id', $userId)->get())
            ->concat(PanLinkedVerifications::where('user_id', $userId)->get())
            ->concat(PanMaskedVerifications::where('user_id', $userId)->get())
            ->concat(PanDobVerifications::where('user_id', $userId)->get())
            ->concat(PanAdvanceVerifications::where('user_id', $userId)->get());


        $panCount = $panCollection->count();
        $panFees  = $panCollection->sum(fn($item) => (float) $item->fees);
        $panAvg   = $panCount > 0 ? $panFees / $panCount : 0;

        $corporateCollection = collect()
            ->concat(CompanyVerifications::where('user_id', $userId)->get())
            ->concat(DinVerifications::where('user_id', $userId)->get())
            ->concat(GstinVerifications::where('user_id', $userId)->get());

        $corporateCount = $corporateCollection->count();
        $corporateFees  = $corporateCollection->sum(fn($item) => (float) $item->fees);
        $corporateAvg   = $corporateCount > 0 ? $corporateFees / $corporateCount : 0;


        $voteridCollection = collect()
            ->concat(VoterVerifications::where('user_id', $userId)->get());

        $voteridCount = $voteridCollection->count();
        $voteridFees  = $voteridCollection->sum(fn($item) => (float) $item->fees);
        $voteridAvg   = $voteridCount > 0 ? $voteridFees / $voteridCount : 0;


        $licenseCollection = collect()
            ->concat(LicenseVerifications::where('user_id', $userId)->get());

        $LicenseCount = $licenseCollection->count();
        $LicenseFees  = $licenseCollection->sum(fn($item) => (float) $item->fees);
        $LicenseAvg   = $LicenseCount > 0 ? $LicenseFees / $LicenseCount : 0;
        // 

        $RcCollection = collect()
            ->concat(RcBookVerifications::where('user_id', $userId)->get())
            ->concat(RcSpecialVerifications::where('user_id', $userId)->get())
            ->concat(RcMobilelVerifications::where('user_id', $userId)->get())
            ->concat(RcEngineVerifications::where('user_id', $userId)->get())
            ->concat(FastagVerifications::where('user_id', $userId)->get());


        $RCCount = $RcCollection->count();
        $RCFees  = $RcCollection->sum(fn($item) => (float) $item->fees);
        $RCAvg   = $RCCount > 0 ? $RCFees / $RCCount : 0;

        // 

        $BankCollection = collect()
            ->concat(BankVerificationPennyDrop::where('user_id', $userId)->get())
            ->concat(BankMobileUpi::where('user_id', $userId)->get())
            ->concat(BankMobileUpiAdvance::where('user_id', $userId)->get())
            ->concat(BankVerification::where('user_id', $userId)->get())
            ->concat(BankUpiVerification::where('user_id', $userId)->get())
            ->concat(BankVerificationPennyLess::where('user_id', $userId)->get())
            ->concat(BankIfscVerification::where('user_id', $userId)->get());


        $BankCount = $BankCollection->count();
        $BankFees  = $BankCollection->sum(fn($item) => (float) $item->fees);
        $BankAvg   = $BankCount > 0 ? $BankFees / $BankCount : 0;


        return response()->json([
            'status' => true,
            'walletbalance' => $user->wallet,

            'usage_summary' => [
                [
                    'service' => 'Aadhaar OKYC',
                    'count'   => $aadhaarCount,
                    'cost'    => $aadhaarFees,
                    'avgCost' => $aadhaarAvg,
                ],
                [
                    'service' => 'PAN Verification',
                    'count'   => $panCount,
                    'cost'    => $panFees,
                    'avgCost' => $panAvg,
                ],
                [
                    'service' => 'VOTERID Verification',
                    'count'   => $voteridCount,
                    'cost'    => $voteridFees,
                    'avgCost' => $voteridAvg,
                ],
                [
                    'service' => 'License Verification',
                    'count'   => $LicenseCount,
                    'cost'    => $LicenseFees,
                    'avgCost' => $LicenseAvg,
                ],
                [
                    'service' => 'Corporate Verification',
                    'count'   => $corporateCount,
                    'cost'    => $corporateFees,
                    'avgCost' => $corporateAvg,
                ],
                [
                    'service' => 'RCBook Verification',
                    'count'   => $RCCount,
                    'cost'    => $RCFees,
                    'avgCost' => $RCAvg,
                ],
                [
                    'service' => 'Bank Verification',
                    'count'   => $BankCount,
                    'cost'    => $BankFees,
                    'avgCost' => $BankAvg,
                ]
            ]
        ]);
    }
    public function topup_history(Request $request)
    {


        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }


        $data = UserTopup::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->select('order_id', 'invoice_id', 'amount', 'status', 'created_at')
            ->get();


        return response()->json([
            'status' => true,
            'data' => $data,

        ]);
    }

    public function invoice_download(Request $request)
    {

        $request->validate([
            'invoice_id' => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $invoice = UserTopup::where('user_id', $user->id)
            ->where('invoice_id', $request->invoice_id)
            ->first();

        if (!$invoice) {
            return response()->json([
                'status' => false,
                'message' => 'Invoice not found'
            ], 404);
        }

        // Simulate invoice generation (in real application, generate PDF or similar)
        $invoiceData = [
            // 'order_id'   => $invoice->order_id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'invoice_id' => $invoice->invoice_id,
            'amount'     => $invoice->amount,
            'status'     => $invoice->status,
            'date'       => $invoice->created_at->toDateTimeString(),
        ];

        $html = View::make('topup_Invoice', $invoiceData)->render();

        $pdfName = 'Invoice.pdf';
        return response()->stream(
            fn() => print(Pdf::loadHTML($html)->setPaper('letter', 'landscape')->output()),
            200,
            ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="Invoice.pdf"']
        );
    }

    public function download_all_invoices()
    {
        return Excel::download(new UserTopupsExport, 'all_invoices.xlsx');
    }
}
