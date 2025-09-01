<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRelationsToOrderServiceFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_service_files', function (Blueprint $table) {
            $table->dropForeign(['order_service_id']);
            $table->foreign('order_service_id')->references('id')->on('order_services')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_service_files', function (Blueprint $table) {
            $table->dropForeign(['order_service_id']);
            $table->foreign('order_service_id')->references('id')->on('order_services');
        });
    }
}
