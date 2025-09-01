<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDentistProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dentist_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('dentist_id')->index()->default(0);
            $table->string('profile_name');
            $table->string('locations')->nullable();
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
        Schema::dropIfExists('dentist_profiles');
    }
}
