<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('business_type')->nullable();
            $table->string('legal_name_of_business')->nullable();
            $table->string('trade_name_of_business')->nullable();
            $table->json('nature_of_business_activities')->nullable();
            $table->json('principal_place_split_address')->nullable();
            $table->json('additional_address_array')->nullable();
            $table->text('principal_place_address')->nullable();
            $table->string('gstin')->nullable();
            $table->string('pancard_number')->nullable();
            $table->string('pancard_name')->nullable();
            $table->text('pancard_image')->nullable();
            $table->date('dob')->nullable();
            $table->string('aadhaar_number')->nullable();
            $table->string('aadhaar_name')->nullable();
            $table->text('aadhaar_front_image')->nullable();
            $table->text('aadhaar_back_image')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('holder_name')->nullable();
            $table->text('website_url')->nullable();
            $table->string('services_products_offered')->nullable();
            $table->string('use_case_for_kyc_api')->nullable();
            $table->boolean('i_agree')->default(false);
            $table->boolean('is_verified')->default(false);

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_details');
    }
};
