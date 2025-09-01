<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPromoCodeColumnsToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->bigInteger('promo_code_id')->after('tax')->default(0);
            $table->string('promo_code')->after('promo_code_id')->nullable();
            $table->decimal('promo_desc_val', 10, 2)->after('promo_code')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('promo_code_id');
            $table->dropColumn('promo_code');
            $table->dropColumn('promo_desc_val');
        });
    }
}
