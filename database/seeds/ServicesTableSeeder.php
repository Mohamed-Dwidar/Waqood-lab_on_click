<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ServicesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('services')->truncate();

        DB::table('services')->insert(['name' => 'Diagnostic']);
        DB::table('services')->insert(['name' => 'Crown']);
        DB::table('services')->insert(['name' => 'Bridge']);
        DB::table('services')->insert(['name' => 'Denture']);
        DB::table('services')->insert(['name' => 'Additional']);
    }
}
