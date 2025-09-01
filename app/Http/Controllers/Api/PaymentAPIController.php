<?php

namespace App\Http\Controllers\API;

use App\Helpers\HyperPay;
use App\Http\Controllers\Controller;
use Facades\App\Helpers\HyperPayService;
use Illuminate\Http\Request;

class PaymentAPIController extends Controller
{

    use HyperPay;

    public $entity_id;
    public $token;

    public function __construct()
    {

        $this->entity_id = $this->getEntityId();
        $this->token = $this->getToken();
    }



    public function getCheckoutId()
    {

//        $amount = $request->get('amount');

        $amount = 80;

        $result=HyperPayService::requestCheckoutId($amount);

        $data = json_decode($result);

        return response()->json($data);

    }

    function getStoreDataStandAlone()
    {

        $result=HyperPayService::requestStoreDataStandAlone();

        $data = json_decode($result);

        return response()->json($data);

    }



    function getShopperResultURL()
    {

        $resourcePath = request()->get('resourcePath');

        $res=json_decode(HyperPayService::getResult($resourcePath));

        return response()->json($res);

    }

    function delete(){

        $res=json_decode(HyperPayService::delete("8ac7a4a06d437740016d445673c54fa4"));

        return response()->json($res);
    }





}
