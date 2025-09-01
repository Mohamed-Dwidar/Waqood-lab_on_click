<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRegColumsToLabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('labs', function (Blueprint $table) {
            $table->string('license')->after('have_delivery')->nullable();
            $table->string('commercial_reg')->after('license')->nullable();
            $table->string('national_id')->after('commercial_reg')->nullable();
            $table->string('commission')->after('national_id')->nullable();
            $table->string('contract')->after('commission')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('labs', function (Blueprint $table) {
            $table->dropColumn('license');
            $table->dropColumn('commercial_reg');
            $table->dropColumn('national_id');
            $table->dropColumn('commission');
            $table->dropColumn('contract');
        });
    }
}
