<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use App\Models\BankMobileUpi;
use App\Models\PanAdhaarLink;
use App\Models\BankVerification;
use App\Models\DinVerifications;
use App\Models\AadhaarValidations;
use App\Models\GstinVerifications;
use App\Models\VoterVerifications;
use App\Models\BankUpiVerification;
use App\Models\FastagVerifications;
use App\Models\PanDobVerifications;
use App\Models\RcBookVerifications;
use Illuminate\Support\Facades\Log;
use App\Models\AadhaarVerifications;
use App\Models\BankIfscVerification;
use App\Models\BankMobileUpiAdvance;
use App\Models\CompanyVerifications;
use App\Models\LicenseVerifications;
use App\Models\PancardVerifications;
use Illuminate\Support\Facades\Auth;
use App\Models\RcEngineVerifications;
use App\Models\PanLinkedVerifications;
use App\Models\PanMaskedVerifications;
use App\Models\RcMobilelVerifications;
use App\Models\RcSpecialVerifications;
use App\Models\PanAdvanceVerifications;
use App\Models\PancardLiteVerification;
use App\Models\BankVerificationPennyDrop;
use App\Models\BankVerificationPennyLess;
use Illuminate\Support\Collection;

class BackendApiController extends Controller
{

    public function filterdata(Request $request)
    {

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        Log::info('Filter Data Request: ', $request->all());


        if ($request->dataType === 'bank_account') {
            $query = BankVerification::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'account_number',
                'ifsc_code',
                'full_name',
                'account_exists',
                'status',
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('account_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'bank_account_penny') {
            $query = BankVerificationPennyDrop::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'account_number',
                'ifsc_code',
                'full_name',
                'account_exists',
                'status',
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('account_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'bankbank_account_penny_less') {
            $query = BankVerificationPennyLess::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'account_number',
                'ifsc_code',
                'full_name',
                'account_exists',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('account_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'bank_mobile_to_upi') {
            $query = BankMobileUpi::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'phone_number',
                'upi_id',
                'name',
                'psp_name',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('phone_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'bank_mobile_upi') {
            $query = BankUpiVerification::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'upi_id',
                'name_at_bank',
                'account_exists',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('upi_id', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'aadhaar_otp_verification') {
            $query = AadhaarVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'aadhaar_number',
                'full_name',
                'dob',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('aadhaar_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'aadhaar_validation') {
            $query = AadhaarValidations::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'aadhaar_number',
                'state',
                'gender',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('aadhaar_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'pancard_lite_verification') {
            $query = PancardLiteVerification::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'pancard_number',
                'full_name',
                'category',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('pancard_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'pancard_link_aadhar') {
            $query = PanAdhaarLink::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'pancard_number',
                'aadhaar_number',
                'is_linked',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('pancard_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'pancard_verification') {
            $query = PancardVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'pancard_number',
                'is_valid',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('pancard_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'pandob_verification') {
            $query = PanDobVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'pancard_number',
                'dob',
                'full_name',
                'category',
                'gender',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('pancard_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'panadvance_verification') {
            $query = PanAdvanceVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'pancard_number',
                'dob',
                'full_name',
                'category',
                'gender',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('pancard_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'rc_full_verification') {
            $query = RcBookVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'registration_date',
                'rc_number',
                'owner_name',
                'maker_model',
                'rc_status',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('rc_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'rc_special_verification') {
            $query = RcSpecialVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'rc_number',
                'registration_date',
                'owner_name',
                'maker_model',
                'rc_status',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('rc_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'license_verification') {
            $query = LicenseVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'license_number',
                'dob',
                'name',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('license_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'voter_verification') {
            $query = VoterVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'name',
                'dob',
                'voter_id',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('voter_id', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'company_verification') {
            $query = CompanyVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'company_id',
                'company_name',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('company_id', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'din_verification') {
            $query = DinVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'din_number',
                'full_name',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('din_number', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
        if ($request->dataType === 'gst_verification') {
            $query = GstinVerifications::where('user_id', $user->id)->select([
                'id',
                'created_at',
                'verification_id',
                'gstin',
                'legal_name',
                'status'
            ]);

            // 🔍 Search by verification_id OR account_number
            if ($request->filled('search_value')) {
                $query->where(function ($q) use ($request) {
                    $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                        ->orWhere('gstin', 'like', '%' . $request->search_value . '%');
                });
            }

            // ✅ Status filter (ONLY when not empty)
            if (
                $request->has('statuses') &&
                is_array($request->statuses) &&
                count($request->statuses) > 0
            ) {
                $query->whereIn('status', $request->statuses);
            }

            $data = $query
                ->orderBy('id', 'desc')
                ->paginate(5);

            Log::info('Filtered Data Result: ', $data->toArray());

            return response()->json([
                'status' => true,
                'data' => $data
            ], 200);
        }
    }

    public function getUserData(Request $request)
    {
        $user = Auth::user(); // logged-in user

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        return response()->json([
            'status' => true,
            'user' => $user
        ], 200);
    }


    public function dashboaroverview(Request $request)
    {
        $user = Auth::user(); // logged-in user

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $verifiedCount = BankVerificationPennyDrop::where('user_id', $user->id)
            ->where('status', 'verified')
            ->count();
        $verifiedCount = BankMobileUpi::where('user_id', $user->id)
            ->where('status', 'verified')
            ->count();

        return response()->json([
            'status' => true,
            'verified_count' => $verifiedCount
        ], 200);
    }

    public function userinfo(Request $request)
    {
        $user = Auth::user(); // logged-in user

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        $is_verified = false;
        $data = UserDetail::where('user_id', $user->id)->first();

        if ($data) {
            $is_verified = $data->is_verified;
        } else {
            $is_verified = false;
        }


        return response()->json([
            'status' => true,
            'is_verified' => $is_verified
        ], 200);
    }

    public function overviewdata(Request $request)
    {
        $user = Auth::user(); // logged-in user

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }


        $fromDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : null;

        $toDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : null;

        // 📦 All verification models
        $models = [
            AadhaarValidations::class,
            AadhaarVerifications::class,
            PanAdhaarLink::class,
            PanAdvanceVerifications::class,
            PancardLiteVerification::class,
            PanDobVerifications::class,
            PanLinkedVerifications::class,
            PanMaskedVerifications::class,
            VoterVerifications::class,
            LicenseVerifications::class,
            BankIfscVerification::class,
            BankMobileUpi::class,
            BankMobileUpiAdvance::class,
            BankUpiVerification::class,
            BankVerification::class,
            BankVerificationPennyDrop::class,
            BankVerificationPennyLess::class,
            RcBookVerifications::class,
            RcEngineVerifications::class,
            RcMobilelVerifications::class,
            RcSpecialVerifications::class,
            FastagVerifications::class,
            CompanyVerifications::class,
            GstinVerifications::class,
            DinVerifications::class,
        ];
        $modelNames = [
            'AadhaarValidations' => 'Aadhaar Validation',
            'AadhaarVerifications' => 'Aadhaar Verification',
            'PanAdhaarLink' => 'PAN-Aadhaar Link',
            'PanAdvanceVerifications' => 'PAN Advance Verification',
            'PancardLiteVerification' => 'PAN Lite Verification',
            'PanDobVerifications' => 'PAN DOB Verification',
            'PanLinkedVerifications' => 'PAN Linked Verification',
            'PanMaskedVerifications' => 'PAN Masked Verification',
            'VoterVerifications' => 'Voter ID Verification',
            'LicenseVerifications' => 'Driving License Verification',
            'BankIfscVerification' => 'Bank IFSC Verification',
            'BankMobileUpi' => 'Bank Mobile UPI Verification',
            'BankMobileUpiAdvance' => 'Bank Mobile UPI Advance',
            'BankUpiVerification' => 'Bank UPI Verification',
            'BankVerification' => 'Bank Verification',
            'BankVerificationPennyDrop' => 'Bank Penny Drop Verification',
            'BankVerificationPennyLess' => 'Bank Penny-less Verification',
            'RcBookVerifications' => 'RC Book Verification',
            'RcEngineVerifications' => 'RC Engine Verification',
            'RcMobilelVerifications' => 'RC Mobile Verification',
            'RcSpecialVerifications' => 'RC Special Verification',
            'FastagVerifications' => 'FASTag Verification',
            'CompanyVerifications' => 'Company Verification',
            'GstinVerifications' => 'GSTIN Verification',
            'DinVerifications' => 'DIN Verification',
        ];
        $totalVerifications = 0;
        $successCount = 0;
        $failedCount = 0;
        $latestRecords = collect();
        foreach ($models as $model) {

            $query = $model::where('user_id', $user->id);

            if ($fromDate && $toDate) {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
            }

            $totalVerifications += (clone $query)->count();

            $successCount += (clone $query)
                ->where('status', 'success')
                ->count();

            $failedCount += (clone $query)
                ->where('status', 'failed')
                ->count();

            $records = $query->orderByDesc('created_at')
                ->take(5)
                ->get(['verification_id', 'status', 'created_at'])
                ->map(function ($item) use ($model, $modelNames) {
                    $shortName = class_basename($model);
                    return [
                        'verification_id' => $item->verification_id,
                        'status' => $item->status,
                        'model' => $modelNames[$shortName] ?? $shortName,
                        'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                    ];
                });


            $latestRecords = $latestRecords->merge($records);
        }
        $latestRecords = $latestRecords->sortByDesc('created_at')->take(5)->values();
        $successRate = $totalVerifications > 0
            ? round(($successCount / $totalVerifications) * 100, 2)
            : 0;
        return response()->json([
            'status' => true,
            'data' => [
                'totalVerifications' => $totalVerifications,
                'successCount' => $successCount,
                'failedCount' => $failedCount,
                'successRate' => $successRate,
                'walletBalance' => $user->wallet ?? 0,
                'latestVerifications' => $latestRecords,
            ]
        ]);
    }

    public function userdetail(Request $request)
    {
        $user = Auth::user(); // logged-in user

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        $data = UserDetail::with(['user:id,name,email,phone_number'])
            ->where('user_id', $user->id)
            ->select(
                'id',
                'user_id',
                'business_type',
                'gstin',
                'legal_name_of_business',
                'trade_name_of_business',
                'principal_place_address',
                'additional_address_array',
                'website_url'
            )
            ->first();

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'User details not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $data,

        ], 200);
    }
}
