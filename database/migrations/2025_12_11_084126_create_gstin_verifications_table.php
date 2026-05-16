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
        Schema::create('gstin_verifications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->string('verification_id')->unique();
            $table->string('gstin');

            $table->string('pan_number')->nullable();
            $table->string('business_name')->nullable();
            $table->string('legal_name')->nullable();
            $table->string('center_jurisdiction')->nullable();
            $table->string('state_jurisdiction')->nullable();
            $table->date('date_of_registration')->nullable();
            $table->string('constitution_of_business')->nullable();
            $table->string('taxpayer_type')->nullable();
            $table->string('gstin_status')->nullable();
            $table->date('date_of_cancellation')->nullable();
            $table->string('field_visit_conducted')->nullable();
            $table->json('nature_bus_activities')->nullable();
            $table->string('nature_of_core_business_activity_code')->nullable();
            $table->string('nature_of_core_business_activity_description')->nullable();
            $table->json('filing_status')->nullable();
            $table->text('address')->nullable();
            $table->json('hsn_info')->nullable();

            $table->string('status')->default('failed');
            $table->text('message')->nullable();
            $table->string('source');
            $table->decimal('fees', 10, 2)->default(0);
            $table->decimal('api_fees', 10, 2)->default(0);
            $table->string('request_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gstin_verifications');
    }
};
