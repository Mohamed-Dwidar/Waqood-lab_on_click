<?php

use Illuminate\Database\Seeder;

class DentistStatusesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('dentist_statuses')->truncate();

        DB::table('dentist_statuses')->insert(['status' => 'Active']);
        DB::table('dentist_statuses')->insert(['status' => 'Suspended']);
        DB::table('dentist_statuses')->insert(['status' => 'Deleted']);
    }
}
