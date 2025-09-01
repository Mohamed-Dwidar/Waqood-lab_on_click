<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('settings')->truncate();

        DB::table('settings')->insert(['terms' => 'Lab On Click Terms and conditions']);
    }
}
