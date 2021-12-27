<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDashboardCalendarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dashboard_calendars', function (Blueprint $table) {
            $table->id();
            $table->string('customer');
            $table->string('status');
            $table->string('skema');
            $table->text('asesor');
            $table->string('tuk');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('plan');
            $table->string('actual');
            $table->string('created_by');
            $table->string('updated_by');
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
        Schema::dropIfExists('dashboard_calendars');
    }
}
