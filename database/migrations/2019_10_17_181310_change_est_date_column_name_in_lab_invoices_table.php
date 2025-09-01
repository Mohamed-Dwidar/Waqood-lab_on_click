<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeEstDateColumnNameInLabInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lab_invoices', function (Blueprint $table) {
            $table->renameColumn('est_date', 'pay_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lab_invoices', function (Blueprint $table) {
            $table->renameColumn('pay_date', 'est_date');
        });
    }
}
