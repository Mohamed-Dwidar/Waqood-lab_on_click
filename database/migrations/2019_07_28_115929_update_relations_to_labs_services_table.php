<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRelationsToLabsServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('labs_services', function (Blueprint $table) {
            $table->dropForeign(['service_option_id']);
            $table->dropForeign(['lab_id']);
            $table->foreign('lab_id')->references('id')->on('labs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('labs_services', function (Blueprint $table) {
            $table->dropForeign(['lab_id']);
            $table->foreign('lab_id')->references('id')->on('labs');
        });
    }
}
