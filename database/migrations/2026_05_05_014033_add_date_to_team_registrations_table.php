<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDateToTeamRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('team_registrations', function (Blueprint $table) {
            $table->date('sparing_date')->nullable();
        });
    }

    public function down()
    {
        Schema::table('team_registrations', function (Blueprint $table) {
            $table->dropColumn('sparing_date');
        });
    }
}
