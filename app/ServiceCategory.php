<?php

namespace App;
use App\Service;
use App\ServiceOption;


use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    protected $fillable = [
        'service_id',
        'name'
    ];
    public $timestamps = false;

    public function parentService()
    {
        return $this->belongsTo(Service::class,'service_id');
    }

    public function options()
    {
        return $this->hasMany(ServiceOption::class, 'service_category_id');
    }
}
