<?php

use Illuminate\Database\Seeder;

class LabStatusesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('lab_statuses')->truncate();

        DB::table('lab_statuses')->insert(['status' => 'Active']);
        DB::table('lab_statuses')->insert(['status' => 'Suspended']);
        DB::table('lab_statuses')->insert(['status' => 'Deleted']);
    }
}
