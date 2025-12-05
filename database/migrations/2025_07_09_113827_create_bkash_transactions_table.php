<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBkashTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bkash_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('payment_id')->unique(); // bKash payment ID
            $table->string('trx_id')->nullable();   // Transaction ID (after execute)
            $table->string('invoice_number');       // Your invoice
            $table->string('intent')->default('sale');
            $table->decimal('amount', 12, 2);
            $table->string('currency')->default('BDT');
            $table->enum('status', ['initiated', 'executed', 'failed'])->default('initiated');
        
            $table->json('raw_create_response')->nullable();
            $table->json('raw_execute_response')->nullable();
        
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
        Schema::dropIfExists('bkash_transactions');
    }
}
