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
        Schema::create('pan_dob_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('verification_id')->unique();
            $table->string('pancard_number');
            $table->string('full_name')->nullable();
            $table->string('category')->nullable();
            $table->string('dob')->nullable();
            $table->string('gender')->nullable();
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
        Schema::dropIfExists('pan_dob_verifications');
    }
};
