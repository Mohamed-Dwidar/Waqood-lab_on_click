<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DeleteColumnServiceOptionGroupIdFromServiceOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_options', function (Blueprint $table) {
            $table->dropForeign('service_options_service_option_group_id_foreign');
            $table->dropColumn('service_option_group_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_options', function (Blueprint $table) {
            $table->bigInteger('service_option_group_id')->index()->default(0)->unsigned();
            $table->foreign('service_option_group_id')->references('id')->on('service_option_groups');
        });
    }
}
