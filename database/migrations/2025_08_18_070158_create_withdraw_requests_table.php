<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWithdrawRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('withdraw_requests', function (Blueprint $table) {
            $table->id();
            $table->date('request_date');
            $table->unsignedBigInteger('team_member_id');
            $table->unsignedBigInteger('refferel_id')->nullable();
            $table->decimal('amount', 20, 2);
            $table->string('payment_method')->nullable();
            $table->string('account_number')->nullable();
            $table->tinyInteger('status')->comment('0 = pending, 1 = approve, 2 = reject, 3 = adjust');
            $table->string('remarks', 255)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->foreign('team_member_id')->references('id')->on('team_members')->cascadeOnUpdate()->nullable();
            $table->foreign('user_id')->references('id')->on('admins')->cascadeOnUpdate()->nullable();
            $table->foreign('refferel_id')->references('id')->on('users')->cascadeOnUpdate()->nullable();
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
        Schema::dropIfExists('withdraw_requests');
    }
}