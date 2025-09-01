<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLabsServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labs_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('lab_id')->index()->default(0)->unsigned();
            $table->bigInteger('service_option_id')->index()->default(0)->unsigned();
            $table->integer('est_time')->default(1);
            $table->double('price')->default(0);
            $table->boolean('is_available')->default(1);


            $table->foreign('lab_id')->references('id')->on('labs');
            $table->foreign('service_option_id')->references('id')->on('service_options');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('labs_services');
    }
}
