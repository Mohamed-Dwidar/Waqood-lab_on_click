<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLabInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lab_invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('lab_id')->index()->default(0)->unsigned();
            $table->bigInteger('order_id')->index()->default(0)->unsigned();
            $table->bigInteger('invoice_status_id')->index()->default(0)->unsigned();
            $table->decimal('total_amount', 10, 2)->default('0');
            $table->date('est_date')->nullable();
            $table->timestamps();

            $table->foreign('lab_id')->references('id')->on('labs')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('invoice_status_id')->references('id')->on('invoice_statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lab_invoices');
    }
}
