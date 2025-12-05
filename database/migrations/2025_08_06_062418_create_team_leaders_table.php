<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeamLeadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('team_leaders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('senior_leader_id')
                ->constrained('senior_leaders')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
                $table->foreignId('trainer_id')
                ->constrained('trainers')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('name'); // Name of the team leader
            $table->string('position'); // Position or title
            $table->text('bio')->nullable(); // Biography or description
            $table->string('photo')->nullable(); // URL or path to the photo
            $table->string('email')->unique(); // Email address
            $table->string('phone')->nullable(); // Phone number
            $table->string('department'); // Department or team name
            $table->date('start_date')->nullable(); 
            $table->integer('team_size')->default(0); 
            $table->json('responsibilities')->nullable(); 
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
        Schema::dropIfExists('team_leaders');
    }
}