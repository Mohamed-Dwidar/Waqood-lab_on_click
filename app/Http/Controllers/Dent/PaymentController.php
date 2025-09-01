<?php

namespace App\Http\Controllers\Dent;

use App\Helpers\HyperPay;
use Facades\App\Helpers\HyperPayService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class PaymentController extends Controller
{
use HyperPay;

    public $entity_id;
    public $token;

    public function __construct()
    {

        $this->entity_id=$this->getEntityId();
        $this->token=$this->getToken();
    }


    public function test()
    {

        return view('payment/test');
    }

    public function do(Request $request)
    {

        $amount = $request->get('amount');

        $res = HyperPayService::requestCheckoutId(50);

        $data = json_decode($res);

        return view('payment/pay', compact('data'));

    }

    function request() {
        $url = "https://test.oppwa.com/v1/checkouts";
        $data = "entityId=$this->entity_id" .
            "&amount=92.00" .
            "&currency=EUR" .
            "&paymentType=DB" .
            "&registrations[0].id=8ac7a49f6d3afd6a016d3f1d29ac31b4" .
            "&registrations[1].id=8ac7a49f6d3afd6a016d3f1d2cdd31ee" .
            "&createRegistration=true";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization:Bearer $this->token"));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);// this should be set to true in production
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $responseData = curl_exec($ch);
        if(curl_errno($ch)) {
            return curl_error($ch);
        }
        curl_close($ch);

        return $responseData;
    }


    function hyperpay($amount)
    {
        $url = "https://test.oppwa.com/v1/checkouts";
        $data = "entityId=8ac7a4c76cbd1171016ccc8ec536181f" .
            "&amount=$amount" .
            "&currency=SAR" .
            "&testMode=EXTERNAL" .
            "&merchantTransactionId=125478963" .
            "&createRegistration=true".
            "&paymentType=DB";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization:Bearer $this->token"));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);// this should be set to true in production
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $responseData = curl_exec($ch);
        if (curl_errno($ch)) {
            return curl_error($ch);
        }
        curl_close($ch);
        return $responseData;
    }

    function result(Request $request)
    {


        $resourcePath = $request->get('resourcePath');


        $res=$this->getResult($resourcePath);


        dd($res);

    }

    function getResult($resourcePath) {

        $url = "https://test.oppwa.com/$resourcePath";
        $url .= "?entityId=$this->entity_id" ;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization:Bearer $this->token"));
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);// this should be set to true in production
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $responseData = curl_exec($ch);
        if(curl_errno($ch)) {
            return curl_error($ch);
        }
        curl_close($ch);
        
        return $responseData;
    }



}
