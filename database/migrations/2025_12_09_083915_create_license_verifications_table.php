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
        Schema::create('license_verifications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->string('verification_id')->unique();
            $table->string('license_number');
            $table->date('dob');
            $table->string('state')->nullable();
            $table->string('name')->nullable();

            // Addresses
            $table->text('permanent_address')->nullable();
            $table->string('permanent_zip', 20)->nullable();

            $table->text('temporary_address')->nullable();
            $table->string('temporary_zip', 20)->nullable();

            $table->string('citizenship')->nullable();

            // RTO
            $table->string('ola_name')->nullable();
            $table->string('ola_code')->nullable();

            // Basic Info
            $table->string('gender')->nullable();
            $table->string('current_status')->nullable();
            $table->string('father_or_husband_name')->nullable();


            $table->date('doe')->nullable();
            $table->date('transport_doe')->nullable();
            $table->date('doi')->nullable();
            $table->date('transport_doi')->nullable();
            $table->date('initial_doi')->nullable();


            $table->text('profile_image')->nullable();
            $table->boolean('has_image')->default(false);

            $table->string('blood_group')->nullable();

            $table->json('vehicle_classes')->nullable();
            $table->json('additional_check')->nullable();

            $table->boolean('less_info')->default(false);


            $table->string('status')->default('failed');
            $table->text('message')->nullable();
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
        Schema::dropIfExists('license_verifications');
    }
};
