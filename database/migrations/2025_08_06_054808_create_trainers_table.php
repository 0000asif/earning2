<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('senior_leader_id')
                ->constrained('senior_leaders')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('name'); // Name of the trainer
            $table->string('specialization'); // Training specialization
            $table->text('bio')->nullable(); // Biography or description
            $table->string('photo')->nullable(); // URL or path to the photo
            $table->string('email')->unique(); // Email address
            $table->string('phone')->nullable(); // Phone number
            $table->string('certification')->nullable(); // Certification details
            $table->integer('experience_years')->default(0); // Years of experience
            $table->json('skills')->nullable(); // Array of skills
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
        Schema::dropIfExists('trainers');
    }
}