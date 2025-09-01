<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateServiceOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_options', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('service_id')->index()->default(0)->unsigned();
            $table->bigInteger('service_category_id')->index()->default(0)->unsigned();
            $table->bigInteger('service_option_group_id')->index()->default(0)->unsigned();
            $table->string('name');
            $table->string('option_label');
            $table->string('type');


            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('service_category_id')->references('id')->on('service_categories');
            $table->foreign('service_option_group_id')->references('id')->on('service_option_groups');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_options');
    }
}
