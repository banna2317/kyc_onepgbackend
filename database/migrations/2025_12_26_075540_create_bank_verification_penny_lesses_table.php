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
        Schema::create('bank_verification_penny_lesses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('verification_id')->unique();
            $table->string('account_number');
            $table->string('ifsc_code');
            $table->boolean('account_exists')->default(false);
            $table->string('upi_id')->nullable();
            $table->string('full_name')->nullable();
            $table->json('ifsc_details')->nullable();
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('bank_verification_penny_lesses');
    }
};
