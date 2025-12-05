<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddtasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_packages', function (Blueprint $table) {
            $table->unsignedInteger('current_task_index')->default(1)->after('total_earn');
            $table->dateTime('next_task_at')->nullable()->after('current_task_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_packages', function (Blueprint $table) {
            $table->dropColumn(['current_task_index', 'next_task_at']);
        });
    }
}
