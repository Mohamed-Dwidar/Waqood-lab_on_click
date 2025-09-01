<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRelationsToDentistProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dentist_profiles', function (Blueprint $table) {
            $table->dropForeign(['dentist_id']);
            $table->foreign('dentist_id')->references('id')->on('dentists')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dentist_profiles', function (Blueprint $table) {
            $table->dropForeign(['dentist_id']);
            $table->foreign('dentist_id')->references('id')->on('dentists');
        });
    }
}
