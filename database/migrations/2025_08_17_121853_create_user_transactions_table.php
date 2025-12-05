<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->decimal('debit', 15, 2)->nullable();
            $table->decimal('credit', 15, 2)->nullable();
            $table->string('transaction_id')->unique();
            $table->string('status');
            $table->text('naration')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->foreignId('senior_leader_id')->constrained('senior_leaders')->cascadeOnUpdate()->nullable();
            $table->foreignId('trainer_id')->constrained('trainers')->cascadeOnUpdate()->nullable();
            $table->foreignId('team_leader_id')->constrained('team_leaders')->cascadeOnUpdate()->nullable();
            $table->foreignId('team_member_id')->constrained('team_members')->cascadeOnUpdate()->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_transactions');
    }
}
