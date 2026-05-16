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
        Schema::create('aadhaar_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('aadhaar_number');
            $table->boolean('if_number')->default(false);
            $table->boolean('valid_aadhaar')->default(false);
            $table->string('verification_id')->unique();
            $table->string('full_name')->nullable();
            $table->string('dob')->nullable();
            $table->string('gender', 10)->nullable();
            $table->text('address')->nullable();
            $table->boolean('face_status')->default(false);
            $table->integer('face_score')->default(-1);
            $table->string('zip')->nullable();
            $table->text('profile_image')->nullable();
            $table->text('has_image')->nullable();
            $table->string('email_hash')->nullable();
            $table->string('mobile_hash')->nullable();
            $table->longText('raw_xml')->nullable();
            $table->longText('zip_data')->nullable();
            $table->string('care_of')->nullable();
            $table->string('share_code')->nullable();

            $table->boolean('mobile_verified')->default(false);
            $table->string('reference_id')->nullable();
            $table->string('aadhaar_pdf')->nullable();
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
        Schema::dropIfExists('aadhaar_verifications');
    }
};
