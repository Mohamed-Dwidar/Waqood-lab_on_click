<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ServiceOptionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('service_options')->truncate();

        DB::table('service_options')->insert([
            'service_id' => 1, 'service_category_id' => 1, 'name' => 'Upper', 'type' => 'option', 'full_name' => 'Study model by arch Upper'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 1, 'service_category_id' => 1, 'name' => 'Lower', 'type' => 'option', 'full_name' => 'Study model by arch Lower'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 1, 'service_category_id' => 2, 'name' => 'Wax up per tooth', 'type' => 't_nu', 'full_name' => 'Wax up per tooth'
        ]);



        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'PFM', 'type' => 'radio', 'full_name' => 'Crown + PFM'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'Full Zirconia', 'type' => 'radio', 'full_name' => 'Crown + Full Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'Layered Zirconia', 'type' => 'radio', 'full_name' => 'Crown + Layered Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Crown + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Crown + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Crown + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'Acrylic', 'type' => 'radio', 'full_name' => 'Crown + Acrylic'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 3, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Crown + Resin'
        ]);

        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 4, 'name' => 'Full Zirconia', 'type' => 'radio', 'full_name' => 'Endo Crown + Full Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 4, 'name' => 'Layered Zirconia', 'type' => 'radio', 'full_name' => 'Endo Crown + Layered Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 4, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Endo Crown + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 4, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Endo Crown + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 4, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Endo Crown + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 4, 'name' => 'Acrylic', 'type' => 'radio', 'full_name' => 'Endo Crown + Acrylic'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 4, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Endo Crown + Resin'
        ]);

        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 5, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Veneer + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 5, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Veneer + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 5, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Veneer + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 5, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Veneer + Resin'
        ]);


        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 6, 'name' => 'Full Zirconia', 'type' => 'radio', 'full_name' => 'Inlay + Full Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 6, 'name' => 'Layered Zirconia', 'type' => 'radio', 'full_name' => 'Inlay + Layered Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 6, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Inlay + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 6, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Inlay + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 6, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Inlay + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 6, 'name' => 'Acrylic', 'type' => 'radio', 'full_name' => 'Inlay + Acrylic'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 6, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Inlay + Resin'
        ]);

        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 7, 'name' => 'Full Zirconia', 'type' => 'radio', 'full_name' => 'Onlay + Full Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 7, 'name' => 'Layered Zirconia', 'type' => 'radio', 'full_name' => 'Onlay + Layered Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 7, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Onlay + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 7, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Onlay + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 7, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Onlay + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 7, 'name' => 'Acrylic', 'type' => 'radio', 'full_name' => 'Onlay + Acrylic'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 7, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Onlay + Resin'
        ]);

        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 8, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Maryland bridge + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 8, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Maryland bridge + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 8, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Maryland bridge + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 8, 'name' => 'Acrylic', 'type' => 'radio', 'full_name' => 'Maryland bridge + Acrylic'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 8, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Maryland bridge + Resin'
        ]);

        DB::table('service_options')->insert([
            'service_id' => 2, 'service_category_id' => 9, 'name' => 'Non-Precious Cast Post & Core', 'type' => 'radio', 'full_name' => 'Cast Post & Core + Non-Precious Cast Post & Core'
        ]);




        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'PFM', 'type' => 'radio', 'full_name' => 'Bridge Abutments + PFM'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'Full Zirconia', 'type' => 'radio', 'full_name' => 'Bridge Abutments + Full Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'Layered Zirconia', 'type' => 'radio', 'full_name' => 'Bridge Abutments + Layered Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Bridge Abutments + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Bridge Abutments + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Bridge Abutments + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'Acrylic', 'type' => 'radio', 'full_name' => 'Bridge Abutments + Acrylic'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 10, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Bridge Abutments + Resin'
        ]);

        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'PFM', 'type' => 'radio', 'full_name' => 'Bridge Pontic + PFM'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'Full Zirconia', 'type' => 'radio', 'full_name' => 'Bridge Pontic + Full Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'Layered Zirconia', 'type' => 'radio', 'full_name' => 'Bridge Pontic + Layered Zirconia'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'IPS E.max Press', 'type' => 'radio', 'full_name' => 'Bridge Pontic + IPS E.max Press'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'IPS EMPRESS Esthetics', 'type' => 'radio', 'full_name' => 'Bridge Pontic + IPS EMPRESS Esthetics'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'E.Max CAD', 'type' => 'radio', 'full_name' => 'Bridge Pontic + E.Max CAD'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'Acrylic', 'type' => 'radio', 'full_name' => 'Bridge Pontic + Acrylic'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 3, 'service_category_id' => 11, 'name' => 'Resin', 'type' => 'radio', 'full_name' => 'Bridge Pontic + Resin'
        ]);


        DB::table('service_options')->insert([
            'service_id' => 4, 'service_category_id' => 12, 'name' => 'Upper', 'type' => 'option', 'full_name' => 'Complete denture by arch Upper'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 4, 'service_category_id' => 12, 'name' => 'Lower', 'type' => 'option', 'full_name' => 'Complete denture by arch Lower'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 4, 'service_category_id' => 13, 'name' => 'Acrylic Partial', 'type' => 'option', 'full_name' => 'Partial Acrylic by arch'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 4, 'service_category_id' => 13, 'name' => 'Chrome Cobalt', 'type' => 'option', 'full_name' => 'Partial Chrome cobalt by arch'
        ]);
        // DB::table('service_options')->insert([
        //     'service_id' => 4, 'service_category_id' => 13, 'name' => 'Combined', 'type' => 'option', 'full_name' => 'Partial Combined Acrylic and Chrome cobalt by arch'
        // ]);


        DB::table('service_options')->insert([
            'service_id' => 5, 'service_category_id' => 14, 'name' => 'Upper', 'type' => 'option', 'full_name' => 'Bleaching trays by arch Upper'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 5, 'service_category_id' => 14, 'name' => 'Lower', 'type' => 'option', 'full_name' => 'Bleaching trays by arch Lower'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 5, 'service_category_id' => 15, 'name' => 'Upper', 'type' => 'option', 'full_name' => 'Night guard by arch Upper'
        ]);
        DB::table('service_options')->insert([
            'service_id' => 5, 'service_category_id' => 15, 'name' => 'Lower', 'type' => 'option', 'full_name' => 'Night guard by arch Lower'
        ]);
    }
}
