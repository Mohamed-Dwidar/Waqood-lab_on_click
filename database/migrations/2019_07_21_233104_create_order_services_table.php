<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrderServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('order_id')->unsigned();
            $table->bigInteger('service_id')->unsigned();
            $table->text('impressions')->nullable()->comment('upper|lower|upper,lower');
            $table->text('study_models')->nullable()->comment('upper|lower|upper,lower');
            $table->boolean('have_bite')->default(0);
            $table->string('other_info')->nullable();
            $table->text('further')->nullable();

            $table->text('categories_options')->nullable();

            // $table->timestamps();


            $table->foreign('order_id')->references('id')->on('orders');
            $table->foreign('service_id')->references('id')->on('services');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_services');
    }
}
