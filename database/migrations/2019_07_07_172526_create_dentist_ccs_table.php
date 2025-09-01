<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDentistCcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dentist_ccs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('dentist_id');
            $table->string('cc_name');
            $table->bigInteger('cc_number');
            $table->string('cc_type');
            $table->string('cc_exp_date');
            $table->integer('cc_cvv');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dentist_ccs');
    }
}
