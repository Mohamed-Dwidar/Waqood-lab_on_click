<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderServiceFile extends Model
{
    protected $fillable = [
        'order_service_id',
        'file'
    ];

    public $timestamps = false;
}
