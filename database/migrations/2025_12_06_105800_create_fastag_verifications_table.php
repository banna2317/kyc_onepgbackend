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
        Schema::create('fastag_verifications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->string('verification_id')->unique();
            $table->string('rc_no');
            $table->string('fastag');

            $table->decimal('min_recharge_amount', 12, 2)->nullable();
            $table->decimal('max_recharge_amount', 12, 2)->nullable();
            $table->string('biller_id')->nullable();
            $table->string('biller_name')->nullable();
            $table->decimal('balance', 12, 2)->default(0);
            $table->string('owner_name')->nullable();
            $table->string('source');
            $table->decimal('fees', 10, 2)->default(0);
            $table->decimal('api_fees', 10, 2)->default(0);
            $table->string('status')->default('failed');
            $table->string('message')->nullable();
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
        Schema::dropIfExists('fastag_verifications');
    }
};
