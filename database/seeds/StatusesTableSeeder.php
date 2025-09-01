<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class StatusesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('statuses')->truncate();

        DB::table('statuses')->insert(['status' => 'New']);
        DB::table('statuses')->insert(['status' => 'Paid']);
        DB::table('statuses')->insert(['status' => 'Assigned To Tech']);
        DB::table('statuses')->insert(['status' => 'On Process']);
        DB::table('statuses')->insert(['status' => 'Completed']);
        DB::table('statuses')->insert(['status' => 'Delivered']);
        DB::table('statuses')->insert(['status' => 'Approved']);
        DB::table('statuses')->insert(['status' => 'Rejected']);
        DB::table('statuses')->insert(['status' => 'Refunded']);
    }
}
