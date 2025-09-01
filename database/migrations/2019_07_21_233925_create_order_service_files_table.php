<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrderServiceFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_service_files', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('order_service_id')->unsigned();
            $table->string('file', 200)->nullable();


            $table->foreign('order_service_id')->references('id')->on('order_services');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_service_files');
    }
}
