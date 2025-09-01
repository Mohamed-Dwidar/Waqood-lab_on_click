<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDentistClinicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dentist_clinics', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('dentist_id')->index()->default(0);
            $table->string('clinic_name');
            $table->decimal('lat',10, 7);
            $table->decimal('lng',10, 7);
            $table->integer('payment_method_id')->index()->default(0);
            $table->boolean('is_active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dentist_clinics');
    }
}
