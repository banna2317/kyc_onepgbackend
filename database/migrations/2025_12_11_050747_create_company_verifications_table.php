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
        Schema::create('company_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('verification_id')->unique();

            $table->string('company_id')->nullable();
            $table->string('company_type')->nullable();
            $table->string('company_name')->nullable();
            $table->json('details')->nullable();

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
        Schema::dropIfExists('company_verifications');
    }
};
