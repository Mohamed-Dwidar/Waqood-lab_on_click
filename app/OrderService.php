<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\OrderServiceFile;
use App\Service;

class OrderService extends Model
{
    protected $fillable = [
        'order_id',
        'service_id',
        'impressions',
        'study_models',
        'have_bite',
        'other_info',
        'further',
        'categories_options'
    ];

    public $timestamps = false;


    public function serviceInfo()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function serviceFiles()
    {
        return $this->hasMany(OrderServiceFile::class, 'order_service_id');
    }
}
