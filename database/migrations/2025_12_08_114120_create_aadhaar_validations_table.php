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
        Schema::create('aadhaar_validations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('aadhaar_number');
            $table->string('verification_id')->unique();
            $table->string('state')->nullable();
            $table->string('age_range')->nullable();
            $table->string('gender')->nullable();
            $table->string('masked_mobile_number')->nullable();
            $table->string('aadhaar_status_code')->nullable();
            $table->string('source');
            $table->decimal('fees', 10, 2)->default(0);
            $table->decimal('api_fees', 10, 2)->default(0);
            $table->string('status')->default('failed');
            $table->string('request_id')->nullable();
            $table->text('message')->nullable();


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
        Schema::dropIfExists('aadhaar_validations');
    }
};
