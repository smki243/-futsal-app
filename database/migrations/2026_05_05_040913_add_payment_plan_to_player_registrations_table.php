<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentPlanToPlayerRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('player_registrations', function (Blueprint $table) {
            $table->string('payment_plan')->default('per_session'); // monthly, per_session
        });
    }

    public function down()
    {
        Schema::table('player_registrations', function (Blueprint $table) {
            $table->dropColumn('payment_plan');
        });
    }
}
