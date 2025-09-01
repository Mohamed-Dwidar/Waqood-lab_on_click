<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use DB;
use App\Setting;

class PublicController
{

    public function __construct(Request $request)
    { }


    function terms()
    {
        // DB::statement("SET foreign_key_checks=0");

        // DB::statement("Truncate orders");
        // DB::statement("Truncate order_payment");
        // DB::statement("Truncate lab_invoices");
        // DB::statement("Truncate order_service_files");
        // DB::statement("Truncate order_services");
        

        $terms = Setting::where('id', 1)->first()->terms;
        return response()->json(['terms' => $terms], 200);
    }
}
