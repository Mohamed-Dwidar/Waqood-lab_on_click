<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Lab;
use App\ServiceOption;

class LabServicesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('labs_services')->truncate();

        $labs = Lab::get();
        foreach ($labs as $one_lab) {
            $service_options = ServiceOption::get();
            foreach ($service_options as $one_option) {
                DB::table('labs_services')->insert(['lab_id' => $one_lab->id, 'service_option_id' => $one_option->id, 'est_time' => mt_rand(1,10), 'price' => mt_rand(100,999), 'is_available' => 1]);
            }
        }
    }
}
