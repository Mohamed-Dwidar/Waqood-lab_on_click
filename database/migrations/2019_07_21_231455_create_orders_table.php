<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('order_nu')->index();
            $table->bigInteger('status_id')->unsigned()->default(1);
            $table->bigInteger('dentist_id')->unsigned();
            $table->bigInteger('profile_id')->unsigned();
            $table->bigInteger('lab_id')->unsigned();
            $table->bigInteger('technician_id')->unsigned();
            $table->string('patient_f_name');
            $table->string('patient_l_name');
            $table->string('patient_gender');
            $table->date('due_date');
            $table->date('next_appointmet')->nullable();
            
            $table->text('location');
            $table->text('total_amount');

            $table->timestamps();

            $table->foreign('status_id')->references('id')->on('statuses');
            $table->foreign('dentist_id')->references('id')->on('dentists');
            $table->foreign('profile_id')->references('id')->on('dentist_profiles');
            $table->foreign('lab_id')->references('id')->on('labs');
            $table->foreign('technician_id')->references('id')->on('technicians');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
