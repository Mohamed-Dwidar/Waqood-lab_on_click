<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBankInfoInSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('bank_name')->after('terms')->nullable();
            $table->string('bank_account_name')->after('bank_name')->nullable();
            $table->string('bank_account_number')->after('bank_account_name')->nullable();
            $table->string('bank_iban_number')->after('bank_account_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('bank_name');
            $table->dropColumn('bank_account_name');
            $table->dropColumn('bank_account_number');
            $table->dropColumn('bank_iban_number');
        });
    }
}
