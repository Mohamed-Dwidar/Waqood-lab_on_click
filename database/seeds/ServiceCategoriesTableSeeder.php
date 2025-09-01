<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ServiceCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('service_categories')->truncate();

        DB::table('service_categories')->insert(['service_id' => 1, 'name' => 'Study Model']);
        DB::table('service_categories')->insert(['service_id' => 1, 'name' => 'Wax-Up']);

        DB::table('service_categories')->insert(['service_id' => 2, 'name' => 'Crown']);
        DB::table('service_categories')->insert(['service_id' => 2, 'name' => 'Endo Crown']);
        DB::table('service_categories')->insert(['service_id' => 2, 'name' => 'Veneer']);
        DB::table('service_categories')->insert(['service_id' => 2, 'name' => 'Inlay']);
        DB::table('service_categories')->insert(['service_id' => 2, 'name' => 'Onlay']);
        DB::table('service_categories')->insert(['service_id' => 2, 'name' => 'Maryland bridge']);
        DB::table('service_categories')->insert(['service_id' => 2, 'name' => 'Cast Post & Core']);

        DB::table('service_categories')->insert(['service_id' => 3, 'name' => 'Bridge Abutments']);
        DB::table('service_categories')->insert(['service_id' => 3, 'name' => 'Bridge Pontic']);

        DB::table('service_categories')->insert(['service_id' => 4, 'name' => 'Complete']);
        DB::table('service_categories')->insert(['service_id' => 4, 'name' => 'Partial']);

        DB::table('service_categories')->insert(['service_id' => 5, 'name' => 'Bleaching Tray']);
        DB::table('service_categories')->insert(['service_id' => 5, 'name' => 'Night Guard']);
    }
}
