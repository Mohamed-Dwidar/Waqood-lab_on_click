<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TeethTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('teeth')->truncate();

        for ($i = 11; $i <= 18; $i++) {
            DB::table('teeth')->insert(['t_number' => $i]);
        }
        for ($i = 21; $i <= 28; $i++) {
            DB::table('teeth')->insert(['t_number' => $i]);
        }
        for ($i = 31; $i <= 38; $i++) {
            DB::table('teeth')->insert(['t_number' => $i]);
        }
        for ($i = 41; $i <= 48; $i++) {
            DB::table('teeth')->insert(['t_number' => $i]);
        }
    }
}
