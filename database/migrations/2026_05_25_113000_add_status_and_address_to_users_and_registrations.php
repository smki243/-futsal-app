<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusAndAddressToUsersAndRegistrations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive', 'exited'])->default('active');
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
        });

        Schema::table('player_registrations', function (Blueprint $table) {
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'province', 'city', 'address']);
        });

        Schema::table('player_registrations', function (Blueprint $table) {
            $table->dropColumn(['province', 'city', 'address']);
        });
    }
}
