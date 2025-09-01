<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLocFeesToLabInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lab_invoices', function (Blueprint $table) {
            $table->decimal('loc_fees', 10, 2)->after('total_amount')->default(0);
            $table->decimal('net_amount', 10, 2)->after('loc_fees')->default(0);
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
            $table->dropColumn('loc_fees');
            $table->dropColumn('net_amount');
        });
    }
}
