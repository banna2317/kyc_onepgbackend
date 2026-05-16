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
        Schema::create('rc_special_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('verification_id')->unique();
            $table->string('rc_number')->nullable();
            $table->string('fit_up_to')->nullable();
            $table->string('registration_date')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('father_name')->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('vehicle_category')->nullable();
            $table->string('vehicle_chasi_number')->nullable();
            $table->string('vehicle_engine_number')->nullable();
            $table->string('maker_description')->nullable();
            $table->string('maker_model')->nullable();
            $table->string('body_type')->nullable();
            $table->string('fuel_type')->nullable();
            $table->string('color')->nullable();
            $table->string('norms_type')->nullable();
            $table->string('financer')->nullable();
            $table->string('financed')->nullable();
            $table->string('insurance_company')->nullable();
            $table->string('insurance_policy_number')->nullable();
            $table->string('insurance_upto')->nullable();
            $table->string('manufacturing_date')->nullable();
            $table->string('manufacturing_date_formatted')->nullable();
            $table->string('registered_at')->nullable();
            $table->string('latest_by')->nullable();
            $table->string('less_info')->nullable();
            $table->string('tax_upto')->nullable();
            $table->string('tax_paid_upto')->nullable();
            $table->string('cubic_capacity')->nullable();
            $table->string('vehicle_gross_weight')->nullable();
            $table->string('no_cylinders')->nullable();
            $table->string('seat_capacity')->nullable();
            $table->string('sleeper_capacity')->nullable();
            $table->string('standing_capacity')->nullable();
            $table->string('wheelbase')->nullable();
            $table->string('unladen_weight')->nullable();
            $table->string('vehicle_category_description')->nullable();
            $table->string('pucc_number')->nullable();
            $table->string('pucc_upto')->nullable();
            $table->string('permit_number')->nullable();
            $table->string('permit_issue_date')->nullable();
            $table->string('permit_valid_from')->nullable();
            $table->string('permit_valid_upto')->nullable();
            $table->string('permit_type')->nullable();
            $table->string('national_permit_number')->nullable();
            $table->string('national_permit_upto')->nullable();
            $table->string('national_permit_issued_by')->nullable();
            $table->string('non_use_status')->nullable();
            $table->string('non_use_from')->nullable();
            $table->string('non_use_to')->nullable();
            $table->string('blacklist_status')->nullable();
            $table->text('noc_details')->nullable();
            $table->string('owner_number')->nullable();
            $table->string('rc_status')->nullable();
            $table->string('masked_name')->nullable();
            $table->text('challan_details')->nullable();
            $table->string('variant')->nullable();
            $table->string('rto_code')->nullable();
            $table->string('status')->default('failed');
            $table->string('message')->nullable();
            $table->string('request_id')->nullable();
            $table->string('source');
            $table->decimal('fees', 10, 2)->default(0);
            $table->decimal('api_fees', 10, 2)->default(0);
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
        Schema::dropIfExists('rc_special_verifications');
    }
};
