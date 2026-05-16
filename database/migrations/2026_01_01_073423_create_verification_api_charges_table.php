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
        Schema::create('verification_api_charges', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('api_name');
            $table->decimal('charge', 8, 2)->default(0);
            $table->decimal('api_fees', 10, 2)->default(0);
            $table->enum('status', ['active', 'inactive', 'coming_soon'])
                ->default('inactive');
            $table->boolean('subscription_required')
                ->default(false);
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
        Schema::dropIfExists('verification_api_charges');
    }
};
