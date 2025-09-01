<?php
/**
 * Created by PhpStorm.
 * User: mallahsoft
 * Date: 10/09/19
 * Time: 11:25 ص
 */

namespace App\Helpers;


trait HyperPay
{


    /**
     * @return \Illuminate\Config\Repository|mixed
     */
    public function getEntityId()
    {

        return config('hyperpay.entity_id');
    }

    /**
     * @return \Illuminate\Config\Repository|mixed
     */
    public function getToken()
    {
        return config('hyperpay.token');
    }

}