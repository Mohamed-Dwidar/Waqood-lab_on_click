<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function __construct()
    {
        //$this->middleware('auth:dent');
    }

    public function createOrder($view_name)
    {
        return view($view_name);
    }
}
