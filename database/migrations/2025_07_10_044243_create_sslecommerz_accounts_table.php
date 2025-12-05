<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSslecommerzAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sslecommerz_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('store_id')->nullable();
            $table->string('store_password')->nullable();
            $table->string('currency')->nullable();
            $table->string('success_url')->nullable();
            $table->string('fail_url')->nullable();
            $table->string('cancle_url')->nullable();
            $table->string('ipn_url')->nullable();
            $table->string('init_url')->nullable();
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
        Schema::dropIfExists('sslecommerz_accounts');
    }
}
