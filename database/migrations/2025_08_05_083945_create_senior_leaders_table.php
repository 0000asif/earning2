<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSeniorLeadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('senior_leaders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate();
            $table->string('name'); // Name of the senior leader
            $table->string('position'); // Position or title of the senior leader
            $table->text('bio')->nullable(); // Biography or description of the senior leader
            $table->string('photo')->nullable(); // URL or path to the photo of the senior leader
            $table->string('email')->unique(); // Email address of the senior leader
            $table->string('phone')->nullable(); // Phone number of the senior leader
            $table->string('department')->nullable(); // Department or area of responsibility
            $table->date('start_date')->nullable(); // Start date in the position
            $table->boolean('active')->default(true); 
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
        Schema::dropIfExists('senior_leaders');
    }
}