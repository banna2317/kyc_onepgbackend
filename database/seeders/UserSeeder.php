<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserDetail;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use App\Models\BankMobileUpi;
use Illuminate\Database\Seeder;
use App\Models\UserCustomApiCharges;

use Illuminate\Support\Facades\Hash;
use App\Models\VerificationApiCharges;
use App\Models\BankVerificationPennyDrop;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Dhamo Admin',
            'phone_number' => '+919876543210',
            'email' => 'admin@example.com',
            'password' => Hash::make('dhamo123'),
        ]);

        // $faker = Faker::create('en_IN'); // India specific

        // for ($i = 11; $i <= 20; $i++) {

        //     $email = "user{$i}@example.com";
        //     $commonName = $faker->name(); // SAME name everywhere

        //     // 1️⃣ Create User
        //     $user = User::create([
        //         'name' => $commonName,
        //         'email' => $email,
        //         'password' => Hash::make($email), // password = email
        //         'phone_number' => $faker->numerify('9#########'),
        //         'wallet' => $faker->randomFloat(2, 100, 5000),
        //         'user_active' => 1,
        //     ]);

        //     // 2️⃣ Create User Detail
        //     UserDetail::create([
        //         'user_id' => $user->id,

        //         'business_type' => $faker->randomElement(['private_limited', 'public_limited', 'partnership', 'llp', 'sole_proprietorship']),

        //         // ✅ GST format (India)
        //         'gstin' => $faker->regexify('[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}'),

        //         // ✅ PAN
        //         'pancard_number' => $faker->regexify('[A-Z]{5}[0-9]{4}[A-Z]{1}'),
        //         'pancard_name' => $commonName,

        //         // ✅ Aadhaar
        //         'aadhaar_number' => $faker->numerify('############'),
        //         'aadhaar_name' => $commonName,

        //         // ✅ Bank
        //         'account_number' => $faker->bankAccountNumber(),
        //         'ifsc_code' => $faker->regexify('[A-Z]{4}0[A-Z0-9]{6}'),
        //         'holder_name' => $commonName,

        //         'dob' => $faker->date(),
        //         'website_url' => $faker->url(),
        //         'services_products_offered' => 'KYC API Services',
        //         'use_case_for_kyc_api' => 'Verification purpose',

        //         'i_agree' => true,
        //         'is_verified' => true,
        //     ]);
        // }


        // $faker = Faker::create();
        // $baseDate = now();
        // for ($i = 1; $i <= 50; $i++) {

        //     $userId = User::where('id', '!=', 1)
        //         ->inRandomOrder()
        //         ->value('id');
        //     $status = $faker->randomElement(['success', 'failed']);
        //     $last = BankVerificationPennyDrop::orderBy('id', 'desc')->value('verification_id');

        //     // 2️⃣ NUMBER NIKALO
        //     if ($last) {
        //         $number = intval(substr($last, 3)); // VER000001 → 1
        //         $newNumber = $number + 1;
        //     } else {
        //         $newNumber = 1; // first order
        //     }

        //     // 3️⃣ FORMAT KARO
        //     if ($newNumber < 1000000) {
        //         // 6 digits padding
        //         $formattedNumber = str_pad($newNumber, 6, '0', STR_PAD_LEFT);
        //     } else {
        //         // 7,8,9... digits automatic grow
        //         $formattedNumber = $newNumber;
        //     }
        //     $verificationId = "BPV" . $formattedNumber;
        //     $user = User::find($userId);
        //     $verifyapi = VerificationApiCharges::where('api_name', 'Bank Account Verification Penny Drop')
        //         ->where('status', 'active')->first();

        //     $fees = null;
        //     if ($verifyapi) {

        //         $fees  = UserCustomApiCharges::where('user_id', $userId)->where('verification_api_charge_id', $verifyapi->id)->value('charge');

        //         if ($fees === null) {
        //             $fees = $verifyapi->charge;
        //         }
        //     } else {
        //         return response()->json([
        //             'status' => false,
        //             'message' => 'Api not allow'
        //         ]);
        //     }
        //     $user->wallet -= $fees;
        //     $user->save();

        //     $baseData = [
        //         'user_id' => $userId,
        //         'account_number' => $faker->bankAccountNumber,
        //         'ifsc_code' => $faker->regexify('[A-Z]{4}0[A-Z0-9]{6}'),
        //         'verification_id' => $verificationId,
        //         'message' => 'Verification ' . $status,
        //         'status' => $status,
        //         'source' => 'login',
        //         'fees' => $fees,
        //         'request_id' => rand(1000000000, 9999999999),
        //     ];

        //     $successData = $status === 'success' ? [
        //         'full_name' => $faker->name,
        //         'remarks' => $faker->sentence,
        //         'upi_id' => $faker->userName . '@upi',
        //         'txn_ref_id' => 'TXN-' . rand(1000000000, 9999999999),
        //         'account_exists' => true,
        //     ] : [
        //         'account_exists' => false,
        //     ];
        //     $createdAt = $faker->dateTimeBetween($baseDate->copy()->subMonths(6), $baseDate);
        //     $finalData = array_merge($baseData, $successData, [
        //         'created_at' => $createdAt,
        //         'updated_at' => $createdAt,
        //     ]);
        //     BankVerificationPennyDrop::create(($finalData));
        // }

        // $faker = Faker::create();
        // $baseDate = now();
        // $providers = ['oksbi', 'okicici', 'okhdfc', 'okaxis', 'okboi'];
        // $orders = [];

        // for ($i = 1; $i <= 10; $i++) {

        //     // 🔹 Random user (except admin)
        //     $userId = 2;
        //     // $userId = User::where('id', '!=', 1)
        //     //     ->inRandomOrder()
        //     //     ->value('id');

        //     $user = User::find($userId);
        //     if (!$user) {
        //         continue;
        //     }

        //     // 🔹 API Charges
        //     $verifyapi = VerificationApiCharges::where(
        //         'api_name',
        //         'Mobile To UPI'
        //     )->where('status', 'active')->first();

        //     if (!$verifyapi) {
        //         continue;
        //     }

        //     $fees = UserCustomApiCharges::where('user_id', $userId)
        //         ->where('verification_api_charge_id', $verifyapi->id)
        //         ->value('charge') ?? $verifyapi->charge;

        //     if ($user->wallet < $fees) {
        //         continue;
        //     }

        //     // 🔹 Random date per record
        //     $createdAt = $faker->dateTimeBetween(
        //         $baseDate->copy()->subMonths(6),
        //         $baseDate
        //     );

        //     // 🔹 Status
        //     $status = $faker->randomElement(['success', 'failed']);

        //     // 🔹 Verification ID
        //     $last = BankMobileUpi::orderBy('id', 'desc')->value('verification_id');
        //     $number = $last ? intval(substr($last, 3)) + 1 : 1;
        //     $verificationId = 'BMU' . str_pad($number, 6, '0', STR_PAD_LEFT);

        //     // 🔹 Success-only data
        //     $name = null;
        //     $pspName = null;
        //     $upiId = null;

        //     if ($status === 'success') {
        //         $psp = $faker->randomElement($providers);
        //         $name = $faker->name;
        //         $pspName = strtoupper($psp);
        //         $upiId = $faker->userName . '@' . $psp;
        //     }

        //     $message = $status === 'success'
        //         ? 'Mobile to UPI verified successfully'
        //         : 'Mobile to UPI verification failed';

        //     // 🔹 Wallet deduct (ONLY ONCE)
        //     $user->wallet -= $fees;
        //     $user->save();

        //     // 🔹 Create record
        //     $order = BankMobileUpi::create([
        //         'user_id'         => $userId,
        //         'upi_id'          => $upiId,
        //         'phone_number'    => $faker->numerify('##########'),
        //         'verification_id' => $verificationId,
        //         'source'          => 'login',
        //         'fees'            => $fees,
        //         'name'            => $name,
        //         'psp_name'        => $pspName,
        //         'status'          => $status,
        //         'message'         => $message,
        //         'request_id'      => 'REQ' . $faker->numerify('######'),
        //         'created_at'      => $createdAt,
        //         'updated_at'      => $createdAt,
        //     ]);

        //     $orders[] = $order;
        // }



        



    }
}
