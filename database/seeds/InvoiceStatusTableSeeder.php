<?php

use Illuminate\Database\Seeder;

class InvoiceStatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('invoice_statuses')->truncate();

        DB::table('invoice_statuses')->insert(['status' => 'Unpaid']);
        DB::table('invoice_statuses')->insert(['status' => 'Paid']);
    }
}
