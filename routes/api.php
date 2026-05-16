<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\PanLinkedVerifications;
use App\Models\VerificationApiCharges;
use App\Models\UserCustomApiCharges;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserTopupController;
use App\Http\Controllers\BackendApiController;
use App\Http\Controllers\UserDetailController;
use App\Http\Controllers\UserEmailOtpController;
use App\Http\Controllers\BankMobileUpiController;
use App\Http\Controllers\PanAdhaarLinkController;
use App\Http\Controllers\ApiCredentialsController;
use App\Http\Controllers\BankVerificationController;
use App\Http\Controllers\DinVerificationsController;
use App\Http\Controllers\AadhaarValidationsController;
use App\Http\Controllers\GstinVerificationsController;
use App\Http\Controllers\VoterVerificationsController;
use App\Http\Controllers\BankUpiVerificationController;
use App\Http\Controllers\FastagVerificationsController;
use App\Http\Controllers\PanDobVerificationsController;
use App\Http\Controllers\RcBookVerificationsController;
use App\Http\Controllers\AadhaarVerificationsController;
use App\Http\Controllers\BankIfscVerificationController;
use App\Http\Controllers\BankMobileUpiAdvanceController;
use App\Http\Controllers\CompanyVerificationsController;
use App\Http\Controllers\LicenseVerificationsController;
use App\Http\Controllers\PancardVerificationsController;
use App\Http\Controllers\RcEngineVerificationsController;
use App\Http\Controllers\PanLinkedVerificationsController;
use App\Http\Controllers\PanMaskedVerificationsController;
use App\Http\Controllers\RcMobilelVerificationsController;
use App\Http\Controllers\RcSpecialVerificationsController;
use App\Http\Controllers\PanAdvanceVerificationsController;
use App\Http\Controllers\PancardLiteVerificationController;
use App\Http\Controllers\BankVerificationPennyDropController;
use App\Http\Controllers\BankVerificationPennyLessController;
use App\Http\Controllers\IpWhitelistsController;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});
Route::post('/cashfree/webhook', [UserTopupController::class, 'cashfreeWebhook']);
Route::get('/chek', function () {
    $client_id  = env('CASHFREE_CLIENT_ID');
    $client_secret  = env('CASHFREE_CLIENT_SECRET');
    $payload = [
        'bank_account' => '026291800001191',
        'ifsc' => 'YESB0000262',
        'name' => 'JOHN DOE',
        'phone' => '9999999999'
    ];

    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
        'x-client-id' => $client_id,
        'x-client-secret' => $client_secret,
    ])->post('https://sandbox.cashfree.com/verification/bank-account/sync', $payload);
    $data = $response->json();

    Log::info('dsds', $data);
});

Route::get('/verification-api-charges', function () {
    $record = VerificationApiCharges::create([
        'category' => 'Business Verification',
        'api_name' => 'GSTIN Verification',
        'charge' => 30.00,
        'api_fees' => 0,
        'status' => 'active',
        'subscription_required' => false,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Record created',
        'data' => $record
    ]);
});


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/send-email-otp', [UserEmailOtpController::class, 'send_otp']);
Route::post('/send-phone-otp', [UserEmailOtpController::class, 'send_phone_otp']);
Route::post('/submit-phone-otp', [UserEmailOtpController::class, 'submit_phone_otp']);
Route::post('/submit-email-otp', [UserEmailOtpController::class, 'submit_otp']);

Route::middleware(['api.key'])->group(function () {
   



    Route::post('/verify-bank-account-penny', [BankVerificationPennyDropController::class, 'verifyAccount']);
    Route::post('/verify-bank-account-penny-records', [BankVerificationPennyDropController::class, 'records']);
    Route::post('/verify-bank-account-penny-recordID', [BankVerificationPennyDropController::class, 'recordID']);

    Route::post('/bank-mobile-to-upi', [BankMobileUpiController::class, 'verify']);
    Route::post('/bank-mobile-to-upi-records', [BankMobileUpiController::class, 'records']);
    Route::post('/bank-mobile-to-upi-recordID', [BankMobileUpiController::class, 'recordID']);

    Route::post('/bank-mobile-to-upi-advances', [BankMobileUpiAdvanceController::class, 'verify']);
    Route::post('/bank-mobile-to-upi-advances-records', [BankMobileUpiAdvanceController::class, 'records']);
    Route::post('/bank-mobile-to-upi-advances-recordID', [BankMobileUpiAdvanceController::class, 'recordID']);

    Route::post('/bank-account-verify', [BankVerificationController::class, 'verifyAccount']);
    Route::post('/bank-account-records', [BankVerificationController::class, 'records']);
    Route::post('/bank-account-recordID', [BankVerificationController::class, 'recordID']);


    Route::post('/bank-upi-verify', [BankUpiVerificationController::class, 'verifyAccount']);
    Route::post('/bank-upi-records', [BankUpiVerificationController::class, 'records']);
    Route::post('/bank-upi-recordID', [BankUpiVerificationController::class, 'recordID']);


    Route::post('/verify-bank-account-penny-less', [BankVerificationPennyLessController::class, 'verifyAccount']);
    Route::post('/verify-bank-account-penny-less-records', [BankVerificationPennyLessController::class, 'records']);
    Route::post('/verify-bank-account-penny-less-recordID', [BankVerificationPennyLessController::class, 'recordID']);

    Route::post('/bank-ifsc-verification', [BankIfscVerificationController::class, 'verify']);
    Route::post('/bank-ifsc-verification-records', [BankIfscVerificationController::class, 'records']);

    Route::post('/pan-lite', [PancardLiteVerificationController::class, 'verify']);
    Route::post('/pan-lite-records', [PancardLiteVerificationController::class, 'records']);
    Route::post('/pan-lite-recordID', [PancardLiteVerificationController::class, 'recordID']);

    Route::post('/pan-aadhar-link', [PanAdhaarLinkController::class, 'verify']);
    Route::post('/pan-aadhar-link-records', [PanAdhaarLinkController::class, 'records']);
    Route::post('/pan-aadhar-link-recordID', [PanAdhaarLinkController::class, 'recordID']);

    Route::post('/pan-verification', [PancardVerificationsController::class, 'verify']);
    Route::post('/pan-verification-records', [PancardVerificationsController::class, 'records']);
    Route::post('/pan-verification-recordID', [PancardVerificationsController::class, 'recordID']);

    Route::post('/pan-link', [PanLinkedVerificationsController::class, 'verify']);
    Route::post('/pan-link-records', [PanLinkedVerificationsController::class, 'records']);
    Route::post('/pan-link-recordID', [PanLinkedVerificationsController::class, 'recordID']);

    Route::post('/pan-masked', [PanMaskedVerificationsController::class, 'verify']);
    Route::post('/pan-masked-records', [PanMaskedVerificationsController::class, 'records']);
    Route::post('/pan-masked-recordID', [PanMaskedVerificationsController::class, 'recordID']);

    Route::post('/pan-dob', [PanDobVerificationsController::class, 'verify']);
    Route::post('/pan-dob-records', [PanDobVerificationsController::class, 'records']);
    Route::post('/pan-dob-recordID', [PanDobVerificationsController::class, 'recordID']);

    Route::post('/pan-advance', [PanAdvanceVerificationsController::class, 'verify']);
    Route::post('/pan-advance-records', [PanAdvanceVerificationsController::class, 'records']);
    Route::post('/pan-advance-recordID', [PanAdvanceVerificationsController::class, 'recordID']);

    Route::post('/rc-full', [RcBookVerificationsController::class, 'verify']);
    Route::post('/rc-full-records', [RcBookVerificationsController::class, 'records']);
    Route::post('/rc-full-recordID', [RcBookVerificationsController::class, 'recordID']);


    Route::post('/rc-special', [RcSpecialVerificationsController::class, 'verify']);
    Route::post('/rc-special-records', [RcSpecialVerificationsController::class, 'records']);
    Route::post('/rc-special-recordID', [RcSpecialVerificationsController::class, 'recordID']);

    Route::post('/rc-mobile', [RcMobilelVerificationsController::class, 'verify']);
    Route::post('/rc-mobile-records', [RcMobilelVerificationsController::class, 'records']);
    Route::post('/rc-mobile-recordID', [RcMobilelVerificationsController::class, 'recordID']);

    Route::post('/rc-engine', [RcEngineVerificationsController::class, 'verify']);
    Route::post('/rc-engine-records', [RcEngineVerificationsController::class, 'records']);
    Route::post('/rc-engine-recordID', [RcEngineVerificationsController::class, 'recordID']);

    Route::post('/rc-fastag', [FastagVerificationsController::class, 'verify']);
    Route::post('/rc-fastag-records', [FastagVerificationsController::class, 'records']);
    Route::post('/rc-fastag-recordID', [FastagVerificationsController::class, 'recordID']);


    Route::post('/aadhaar-v2/generate-otp', [AadhaarVerificationsController::class, 'send_otp']);
    Route::post('/aadhaar-v2/submit-otp', [AadhaarVerificationsController::class, 'submit_otp']);
    Route::post('/aadhaar-verification-records', [AadhaarVerificationsController::class, 'records']);
    Route::post('/aadhaar-verification-recordsID', [AadhaarVerificationsController::class, 'recordID']);


    Route::post('/aadhaar-validation', [AadhaarValidationsController::class, 'verify']);
    Route::post('/aadhaar-validation-records', [AadhaarValidationsController::class, 'records']);
    Route::post('/aadhaar-validation-recordID', [AadhaarValidationsController::class, 'recordID']);

    Route::post('/voter-verification', [VoterVerificationsController::class, 'verify']);
    Route::post('/voter-verification-records', [VoterVerificationsController::class, 'records']);
    Route::post('/voter-verification-recordID', [VoterVerificationsController::class, 'recordID']);

    Route::post('/license-verification', [LicenseVerificationsController::class, 'verify']);
    Route::post('/license-verification-records', [LicenseVerificationsController::class, 'records']);
    Route::post('/license-verification-recordID', [LicenseVerificationsController::class, 'recordID']);

    Route::post('/company-verification', [CompanyVerificationsController::class, 'verify']);
    Route::post('/company-verification-records', [CompanyVerificationsController::class, 'records']);
    Route::post('/company-verification-recordID', [CompanyVerificationsController::class, 'recordID']);

    Route::post('/din-verification', [DinVerificationsController::class, 'verify']);
    Route::post('/din-verification-records', [DinVerificationsController::class, 'records']);
    Route::post('/din-verification-recordID', [DinVerificationsController::class, 'recordID']);


    Route::post('/gst-verification', [GstinVerificationsController::class, 'verify']);
    Route::post('/gst-verification-records', [GstinVerificationsController::class, 'records']);
    Route::post('/gst-verification-recordID', [GstinVerificationsController::class, 'recordID']);
});

Route::middleware('api.key')->group(function () {

    Route::get('/balance', function (Request $request) {
        return response()->json([
            'status' => true,
            'user_id' => $request->attributes->get('api_user_id'),
            'message' => 'API working'
        ]);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/user', [BackendApiController::class, 'getUserData']);
    Route::post('/userinfo', [BackendApiController::class, 'userinfo']);
    Route::post('/user-detail', [BackendApiController::class, 'userdetail']);
    Route::post('/getuserdetail', [UserDetailController::class, 'getuserdetail']);
    Route::post('/user-verified-gstin', [UserDetailController::class, 'verifiedGstin']);
    Route::post('/user-verifydocuments', [UserDetailController::class, 'verifydocuments']);
    Route::post('/user-verifypan', [UserDetailController::class, 'verifypan']);
    Route::post('/user-pan-remuv', [UserDetailController::class, 'panremuv']);
    Route::post('/user-verifyaccount', [UserDetailController::class, 'verifyaccount']);
    Route::post('/user-aadhaar-remov', [UserDetailController::class, 'adharfrontremuv']);
    Route::post('/user-verifyaadhar', [UserDetailController::class, 'verifyaadhar']);
    Route::post('/user-BusinessInformation', [UserDetailController::class, 'BusinessInformation']);
    Route::post('/user-termsAccepted', [UserDetailController::class, 'termsAccepted']);
    Route::post('/send-otp-api-key', [ApiCredentialsController::class, 'sendOtp']);
    Route::post('/submit-otp-api-key', [ApiCredentialsController::class, 'submitOtp']);
    Route::post('/credentials-api-key', [ApiCredentialsController::class, 'records']);
    Route::post('/credentials-api-key-deleted', [ApiCredentialsController::class, 'deleted']);

    Route::post('/dashboard-overview', [BackendApiController::class, 'dashboaroverview']);
    Route::post('/user-topup', [UserTopupController::class, 'add_amount']);
    Route::post('/user-wallet', [UserTopupController::class, 'user_wallet']);
    Route::post('/topup-history', [UserTopupController::class, 'topup_history']);
    Route::post('/invoice-download', [UserTopupController::class, 'invoice_download']);
    Route::post('/download-all-invoices', [UserTopupController::class, 'download_all_invoices']);
    Route::post('/filterdata', [BackendApiController::class, 'filterdata']);
    Route::post('/overviewdata', [BackendApiController::class, 'overviewdata']);

   


    Route::post('/add_IPAddress', [IpWhitelistsController::class, 'add_IPAddress']);
    Route::post('/list_IPAddress', [IpWhitelistsController::class, 'list_IPAddress']);
    Route::post('/delete_IPAddress', [IpWhitelistsController::class, 'delete_IPAddress']);
});

Route::get('/apicreate', function () {

    UserCustomApiCharges::create([
        'user_id' => 1,
        'verification_api_charge_id' => 1,
        'charge' => 30,

    ]);
});

