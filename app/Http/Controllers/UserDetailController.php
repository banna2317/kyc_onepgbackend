<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class UserDetailController extends Controller
{

    public function verifiedGstin(Request $request)
    {
        $request->validate([
            'gstin' => 'required|string',
            'business_type' => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $usergstexists = UserDetail::where('user_id', $user->id)
            ->whereNotNull('gstin')
            ->exists();

        if ($usergstexists) {
            return response()->json([
                'status' => false,
                'message' => 'User GSTIN already exists'
            ], 409);
        }

        $gstin = $request->gstin;

        $gstinexists = UserDetail::where('gstin', $gstin)
            ->exists();

        if ($gstinexists) {
            return response()->json([
                'status' => false,
                'message' => 'GSTIN already exists'
            ], 409);
        }
        // 29AAICP2912R1ZR
        $client_id  = env('CASHFREE_CLIENT_ID');
        $client_secret  = env('CASHFREE_CLIENT_SECRET');

        $response = Http::withHeaders([
            'Content-Type'    => 'application/json',
            'x-client-id'     => $client_id,
            'x-client-secret' => $client_secret,
        ])->post('https://sandbox.cashfree.com/verification/gstin', [
            'GSTIN'         => $gstin,

        ]);
        Log::info('Cashfree GSTIN API Response', [
            'status'  => $response->status(),
            'body'    => $response->json(),
        ]);
        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Cashfree API failed',
                'error'   => $response->body(),
            ], 500);
        }
        $data = $response->json();
        if (!isset($data['valid']) || $data['valid'] !== true) {
            return response()->json([
                'status'  => false,
                'message' => $data['message'] ?? 'Invalid GSTIN',
            ], 422);
        }


        $userDetail =  UserDetail::updateOrCreate(
            ['user_id' => $user->id],
            [
                'gstin' => $gstin,
                'legal_name_of_business'=>$data['legal_name_of_business'],
                'trade_name_of_business'=>$data['trade_name_of_business'],
                'nature_of_business_activities'=>$data['nature_of_business_activities'],
                'principal_place_split_address'=>$data['principal_place_split_address'],
                'additional_address_array'=>$data['additional_address_array'],
                'principal_place_address'=>$data['principal_place_address'],
                'business_type' => $request->business_type
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'GSTIN verified and saved successfully',

        ], 200);
    }

    public function getuserdetail(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $userDetail = UserDetail::with([
            'user:id,name,email,phone_number'
        ])->where('user_id', $user->id)->first();

        if (!$userDetail) {
            return response()->json([
                'status' => false,
                'message' => 'User details not found'
            ], 404);
        }


        if (
            is_null($userDetail->business_type) || $userDetail->business_type === '' ||
            is_null($userDetail->gstin) || $userDetail->gstin === ''
        ) {
            return response()->json([
                'status' => true,
                'data' => $userDetail,
                'step' => 2
            ]);
        }
        if (
            is_null($userDetail->pancard_number) || $userDetail->pancard_number === '' ||
            is_null($userDetail->aadhaar_number) || $userDetail->aadhaar_number === '' ||
            is_null($userDetail->account_number) || $userDetail->account_number === ''
        ) {
            return response()->json([
                'status' => true,
                'data' => $userDetail,
                'step' => 3
            ]);
        }
        if (
            is_null($userDetail->website_url) || $userDetail->website_url === '' ||
            is_null($userDetail->services_products_offered) || $userDetail->services_products_offered === '' ||
            is_null($userDetail->use_case_for_kyc_api) || $userDetail->use_case_for_kyc_api === ''
        ) {
            return response()->json([
                'status' => true,
                'data' => $userDetail,
                'step' => 4
            ]);
        }



            return response()->json([
                'status' => true,
                'data' => $userDetail,
                'step' => 6
            ]);
    
        // if (is_null($userDetail->i_agree) || $userDetail->i_agree == 0) {
        //     return response()->json([
        //         'status' => true,
        //         'data' => $userDetail,
        //         'step' => 6
        //     ]);
        // }


        return response()->json([
            'status' => true,
            'data' => $userDetail
        ], 200);
    }

    public function verifydocuments(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        $userDetail = UserDetail::where('user_id', $user->id)->first();
        if (!$userDetail) {
            return response()->json([
                'status' => false,
                'message' => 'User detail not found'
            ], 404);
        }
        $missing = [];
        if (!$userDetail->pancard_number) {
            $missing[] = 'PAN card';
        }
        if (!$userDetail->aadhaar_number) {
            $missing[] = 'Aadhaar card';
        }
        if (!$userDetail->account_number) {
            $missing[] = 'Bank account';
        }

        if (!empty($missing)) {
            return response()->json([
                'status' => false,
                'message' => 'Documents verification incomplete',
                'missing_documents' => $missing
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'All documents verified successfully'
        ]);
    }


    public function verifypan(Request $request)
    {

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $request->validate([
            'pan_image' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);
        $file = $request->file('pan_image');
        $base64Document = base64_encode(file_get_contents($file->getRealPath()));
        $url = 'https://eve.idfy.com/v3/tasks/sync/extract/ind_pan';
        $headers = [
            'Content-Type' => 'application/json',
            'account-id' => '9d6f2c208351/d4a61946-3fc2-4add-bb45-4ba05f4f6e54',
            'api-key' => 'f97bc4e5-f569-4dc6-9b9a-3fc5ca271c53',
        ];

        $data = [
            "task_id" => "74f4c926-250c-43ca-9c53-453e87ceacd1",
            "group_id" => "8e16424a-58fc-4ba4-ab20-5bc8e7c3c41e",
            "data" => [
                "document1" => $base64Document,
            ],
        ];

        $response = Http::withHeaders($headers)->post($url, $data);
        $responseData = $response->json();
        if (!$response->ok() || empty($responseData['result']['extraction_output'])) {
            return response()->json(['error' => 'PAN image unclear or invalid. Please upload a clear PAN card image.'], 400);
        }

        $dob = $responseData['result']['extraction_output']['date_of_birth'] ?? null;
        $name = $responseData['result']['extraction_output']['name_on_card'] ?? null;
        $idNumber = $responseData['result']['extraction_output']['id_number'] ?? null;

        $panexists = UserDetail::where('pancard_number', $idNumber)
            ->exists();

        if ($panexists) {
            return response()->json([
                'status' => false,
                'message' => 'PAN card number already exists'
            ], 409);
        }

        if (!$dob || !$name || !$idNumber) {
            return response()->json(['error' => 'Missing required data for verification.'], 400);
        }
        Log::info('dfvsad', $responseData);

        $url2 = 'https://eve.idfy.com/v3/tasks/async/verify_with_source/ind_pan';
        $data2 = [
            "task_id" => $responseData['task_id'],
            "group_id" => $responseData['group_id'],
            "data" => [
                "id_number" => $idNumber,
                "full_name" => $name,
                "dob" => $dob,
            ],
        ];

        // Make the second API request
        $response2 = Http::withHeaders($headers)->post($url2, $data2);
        $responseData2 = $response2->json();
        Log::info('responseData2', $responseData2);
        if (!isset($responseData2['request_id'])) {
            return response()->json(['error' => 'Failed to verify the document.'], 400);
        }


        $requestId = $responseData2['request_id'];
        $url3 = "https://eve.idfy.com/v3/tasks?request_id={$requestId}";
        $maxTries = 10;
        $try = 0;

        while ($try < $maxTries) {

            try {
                $response3 = Http::withHeaders($headers)
                    ->timeout(15)
                    ->get($url3);

                if (!$response3->successful()) {
                    Log::error('IDFY: API failed', [
                        'status' => $response3->status(),
                        'body'   => $response3->body(),
                    ]);
                    throw new \Exception('Verification service unavailable');
                }

                $responseData3 = $response3->json();
                Log::info('IDFY response', $responseData3);

                // Validate response structure
                if (!isset($responseData3[0])) {
                    throw new \Exception('Invalid verification response');
                }

                $task = $responseData3[0];

                // ✅ COMPLETED
                if ($task['status'] === 'completed') {

                    $sourceOutput = $task['result']['source_output'] ?? null;

                    if (
                        $sourceOutput &&
                        ($sourceOutput['status'] ?? null) === 'id_found'
                    ) {
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('pan_documents', $filename, 'public');

                        UserDetail::updateOrCreate(
                            ['user_id' => $user->id],
                            [
                                'pancard_number' => $sourceOutput['input_details']['input_pan_number'] ?? null,
                                'pancard_name'   => $sourceOutput['input_details']['input_name'] ?? null,
                                'pancard_image' => $path,
                                'dob'   => $sourceOutput['input_details']['input_dob'] ?? null,
                            ]
                        );

                        return response()->json([
                            'status' => true,
                            'message' => 'PAN verified successfully'
                        ]);
                    }

                    return response()->json([
                        'status' => false,
                        'message' => 'PAN details not matched'
                    ], 400);
                }

                // ❌ FAILED
                if ($task['status'] === 'failed') {
                    Log::error('IDFY verification failed', $task);

                    return response()->json([
                        'status' => false,
                        'message' => 'PAN verification failed'
                    ], 400);
                }
            } catch (\Throwable $e) {
                Log::error('IDFY exception', [
                    'message' => $e->getMessage(),
                    'try'     => $try + 1,
                ]);
            }

            sleep(3);
            $try++;
        }
    }

    public function panremuv(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $userDetail = UserDetail::where('user_id', $user->id)->first();

        if (!$userDetail || !$userDetail->pancard_image) {
            return response()->json([
                'status' => false,
                'message' => 'PAN image not found'
            ], 404);
        }

        // Delete the PAN image file from storage
        \Storage::disk('public')->delete($userDetail->pancard_image);

        // Remove the PAN image path from the database
        $userDetail->pancard_image = null;
        $userDetail->pancard_name = null;
        $userDetail->pancard_number = null;
        $userDetail->dob = null;
        $userDetail->save();

        return response()->json([
            'status' => true,
            'message' => 'PAN image removed successfully'
        ], 200);
    }

    public function adharfrontremuv(Request $request)
    {

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $userDetail = UserDetail::where('user_id', $user->id)->first();

        if (!$userDetail || !$userDetail->aadhaar_front_image) {
            return response()->json([
                'status' => false,
                'message' => 'Aadhaar front image not found'
            ], 404);
        }

        // Delete the Aadhaar front image file from storage
        \Storage::disk('public')->delete($userDetail->aadhaar_front_image);
        \Storage::disk('public')->delete($userDetail->aadhaar_back_image);

        // Remove the Aadhaar front image path from the database
        $userDetail->aadhaar_front_image = null;
        $userDetail->aadhaar_back_image = null;
        $userDetail->aadhaar_number = null;
        $userDetail->aadhaar_name = null;
        $userDetail->save();

        return response()->json([
            'status' => true,
            'message' => 'Aadhaar front image removed successfully'
        ], 200);
    }

    public function verifyaadhar(Request $request)
    {


        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $request->validate([
            'aadhar_front' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'aadhar_back' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);


        $userdata = UserDetail::where('user_id', $user->id)->first();

        if ($userdata->pancard_number == null) {
            return response()->json([
                'status' => false,
                'message' => 'Please verify PAN first'
            ], 422);
        }


        $frontFile = $request->file('aadhar_front');
        $backFile = $request->file('aadhar_back');


        $frontBase64 = base64_encode(file_get_contents($frontFile->getRealPath()));
        $backBase64 = base64_encode(file_get_contents($backFile->getRealPath()));

        $url = 'https://eve.idfy.com/v3/tasks/sync/extract/ind_aadhaar';

        // Headers
        $headers = [
            'Content-Type' => 'application/json',
            'account-id' => '9d6f2c208351/d4a61946-3fc2-4add-bb45-4ba05f4f6e54',
            'api-key' => 'f97bc4e5-f569-4dc6-9b9a-3fc5ca271c53',
        ];

        // Data for the first API
        $data = [
            'task_id' => '74f4c926-250c-43ca-9c53-453e87ceacd12',
            'group_id' => '8e16424a-58fc-4ba4-ab20-5bc8e7c3c41e1',
            'data' => [
                'document1' => $frontBase64,
                'document2' => $backBase64,
                'consent' => 'yes',
            ],
        ];

        $response = Http::withHeaders($headers)->post($url, $data);
        Log::info('Response from first API: ' . $response->body());
        if (
            isset($response['error']) &&
            $response['error'] === 'INVALID_IMAGE'
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Aadhaar image is invalid or unclear. Please upload a clear image.',
                'error_code' => 'INVALID_IMAGE'
            ], 422);
        }


        if ($response->failed()) {
            return response('something went wrong', 500);
        }

        if ($response['result']['extraction_output']['date_of_birth'] == '') {
            return response('please select valid document', 400);
        }
        if ($response['result']['extraction_output']['address'] == '') {
            return response('please select valid document', 400);
        }

        $responseData = $response->json();
        $idNumber = $responseData['result']['extraction_output']['id_number'] ?? null;




        if (!$idNumber) {
            return response()->json(['error' => 'Missing required data for verification.'], 400);
        }

        $adharexists = UserDetail::where('aadhaar_number', $idNumber)
            ->exists();

        if ($adharexists) {
            return response()->json([
                'status' => false,
                'message' => 'Aadhaar number already exists'
            ], 409);
        }

        $dob = $responseData['result']['extraction_output']['date_of_birth'];

        Log::info('Aadhaar DOB: ' . $dob . ', PAN DOB: ' . $userdata->dob);
        $aadhaarDob = Carbon::parse($dob)->format('Y-m-d');
        $panDob     = Carbon::parse($userdata->dob)->format('Y-m-d');
        if ($panDob !== $aadhaarDob) {
            return response()->json([
                'status' => false,
                'message' => 'Aadhaar DOB does not match with PAN DOB'
            ], 422);
        }

        $url2 = 'https://eve.idfy.com/v3/tasks/async/verify_with_source/aadhaar_lite';

        // Data for the second API
        $data2 = [
            'task_id' => $responseData['task_id'],
            'group_id' => $responseData['group_id'],
            'data' => [
                'aadhaar_number' => $idNumber,
            ],
        ];

        // Make the second API request
        $response2 = Http::withHeaders($headers)->post($url2, $data2);

        if ($response2->failed()) {
            return response()->json(['error' => 'Second API request failed'], 500);
        }
        Log::info('Response from second API: ' . $response2->body());
        $responseData2 = $response2->json();
        $requestId = $responseData2['request_id'] ?? null;

        if (!$requestId) {
            return response()->json(['error' => 'Failed to retrieve request_id from the second API response'], 400);
        }

        // Third API URL
        $url3 = "https://eve.idfy.com/v3/tasks?request_id={$requestId}";
        $maxTries = 10;
        $try = 0;

        while ($try < $maxTries) {
            try {
                $response3 = Http::withHeaders($headers)
                    ->timeout(15)
                    ->get($url3);

                if (!$response3->successful()) {
                    throw new \Exception('Verification service unavailable');
                }

                $responseData3 = $response3->json();
                Log::info('IDFY response', $responseData3);

                if (!isset($responseData3[0])) {
                    throw new \Exception('Invalid verification response');
                }

                $task = $responseData3[0];

                // ✅ Check completed
                if ($task['status'] === 'completed') {

                    $source = $task['result']['source_output'] ?? null;

                    if ($source && $source['status'] === 'id_found') {

                        $name = $responseData['result']['extraction_output']['name_on_card'];
                        $num = $responseData['result']['extraction_output']['id_number'];
                        $dob = $responseData['result']['extraction_output']['date_of_birth'];


                        $frontFile = $request->file('aadhar_front');
                        $backFile = $request->file('aadhar_back');

                        $frontFilename = time() . '_' . $frontFile->getClientOriginalName();
                        $frontPath = $frontFile->storeAs('aadhar_documents', $frontFilename, 'public');

                        $backFilename = time() . '_' . $backFile->getClientOriginalName();
                        $backPath = $backFile->storeAs('aadhar_documents', $backFilename, 'public');


                        UserDetail::updateOrCreate(
                            ['user_id' => $user->id],
                            [
                                'aadhaar_number' => $num ?? null,
                                'aadhaar_name'   => $name ?? null,
                                'aadhaar_front_image' => $frontPath,
                                'aadhaar_back_image' => $backPath,

                            ]
                        );


                        break;
                    }

                    throw new \Exception('Aadhaar not found');
                }
            } catch (\Throwable $e) {
                Log::error('IDFY exception', [
                    'message' => $e->getMessage(),
                    'try' => $try + 1,
                ]);
            }

            sleep(3);
            $try++;
        }
    }

    public function verifyaccount(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $request->validate([
            'account_number' => 'required|numeric',
            'ifsc_code'      => 'required|string',
            'holder_name'    => 'required|string',
        ]);

        $userDetail = UserDetail::where('user_id', $user->id)->first();

        if (!$userDetail) {
            return response()->json([
                'status' => false,
                'message' => 'User detail not found'
            ], 404);
        }

        try {
            $response = Http::withHeaders([
                'Content-Type'    => 'application/json',
                'x-client-id'     => env('CASHFREE_CLIENT_ID'),
                'x-client-secret' => env('CASHFREE_CLIENT_SECRET'),
            ])->post('https://sandbox.cashfree.com/verification/bank-account/sync', [
                'bank_account' => $request->account_number,
                'ifsc'         => $request->ifsc_code,
                'name'         => $request->holder_name,
            ]);
            $data = $response->json();

            Log::info('Account API Response', $data);
            if (!$response->successful()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Bank verification service unavailable'
                ], 500);
            }



            /** Validation error */
            if (($data['type'] ?? '') === 'validation_error') {
                return response()->json([
                    'status' => false,
                    'message' => $data['message'] ?? 'Validation failed'
                ]);
            }

            /** Invalid account */
            if (($data['account_status'] ?? '') === 'INVALID') {
                return response()->json([
                    'status' => false,
                    'message' => match ($data['account_status_code'] ?? '') {
                        'INVALID_IFSC_FAIL'    => 'Invalid IFSC code',
                        'INVALID_ACCOUNT_FAIL' => 'Invalid account number',
                        default                => 'Bank verification failed',
                    }
                ]);
            }

            /** Valid account */
            if (($data['account_status'] ?? '') === 'VALID') {

                $userDetail->update([
                    'account_number' => $request->account_number,
                    'ifsc_code'      => $data['ifsc_details']['ifsc'] ?? $request->ifsc_code,
                    'holder_name'    => $data['name_at_bank'] ?? $request->holder_name,
                    'is_account_verified' => 1,
                ]);

                return response()->json([
                    'status' => true,
                    'message' => 'Bank verified and saved successfully',

                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Unexpected bank verification response'
            ]);
        } catch (\Exception $e) {
            Log::error('Bank verification error', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while verifying bank account'
            ], 500);
        }
    }


    public function BusinessInformation(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $request->validate([
            'website_url' => 'required|url',
            'services_products_offered' => 'required|string',
            'use_case_for_kyc_api' => 'required|string',

        ]);

        $userDetail = UserDetail::updateOrCreate(
            ['user_id' => $user->id],
            [
                'website_url' => $request->website_url,
                'services_products_offered' => $request->services_products_offered,
                'use_case_for_kyc_api' => $request->use_case_for_kyc_api,

            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Business information saved successfully',

        ], 200);
    }

    public function termsAccepted(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $request->validate([
            'i_agree' => 'required|boolean',
        ]);

        $userDetail = UserDetail::where('user_id', $user->id)
            ->whereNotNull([
                'business_type',
                'gstin',
                'pancard_number',
                'pancard_name',
                'aadhaar_number',
                'aadhaar_name',
                'account_number',
                'ifsc_code',
                'holder_name',
                'website_url',
                'services_products_offered',
                'use_case_for_kyc_api',
            ])
            ->first();

        if (!$userDetail) {
            return response()->json([
                'status' => false,
                'message' => 'Please complete all required KYC details'
            ], 422);
        }

        $userDetail->i_agree = $request->i_agree;
        $userDetail->save();
        return response()->json([
            'status' => true,
            'message' => 'Terms acceptance saved successfully',

        ], 200);
    }
}
