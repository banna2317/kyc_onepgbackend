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
        Schema::create('voter_verifications', function (Blueprint $table) {
            $table->id();



            $table->unsignedBigInteger('user_id');

            $table->string('voter_id');
            $table->string('verification_id')->unique();
            $table->string('gender')->nullable();
            $table->string('state')->nullable();
            $table->string('name')->nullable();
            $table->string('relation_name')->nullable();
            $table->string('relation_type')->nullable();
            $table->string('house_no')->nullable();
            $table->string('dob')->nullable();
            $table->string('age')->nullable();
            $table->string('area')->nullable();
            $table->string('district')->nullable();
            $table->json('additional_check')->nullable();
            $table->boolean('multiple')->default(false);
            $table->string('last_update')->nullable();
            $table->string('assembly_constituency')->nullable();
            $table->string('assembly_constituency_number')->nullable();
            $table->string('polling_station')->nullable();
            $table->string('part_number')->nullable();
            $table->string('part_name')->nullable();
            $table->string('slno_inpart')->nullable();
            $table->string('ps_lat_long')->nullable();
            $table->string('rln_name_v1')->nullable();
            $table->string('rln_name_v2')->nullable();
            $table->string('rln_name_v3')->nullable();
            $table->string('section_no')->nullable();

            $table->string('name_v1')->nullable();
            $table->string('name_v2')->nullable();
            $table->string('name_v3')->nullable();

            $table->string('st_code')->nullable();
            $table->string('parliamentary_constituency')->nullable();
            $table->string('vid')->nullable();

            $table->string('status')->default('failed');
            $table->text('message')->nullable();
            $table->string('source');
            $table->decimal('fees', 10, 2)->default(0);
            $table->decimal('api_fees', 10, 2)->default(0);
            $table->string('request_id')->nullable();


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
        Schema::dropIfExists('voter_verifications');
    }
};
