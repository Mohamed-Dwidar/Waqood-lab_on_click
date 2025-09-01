<?php

namespace App;

use App\Service;
use App\ServiceCategory;
use App\ServiceOptionGroup;
use App\LabsService;

use Illuminate\Database\Eloquent\Model;

class ServiceOption extends Model
{
    protected $fillable = [
        'service_id',
        'service_category_id',
        'name',
        'type',
        'full_name'
    ];
    public $timestamps = false;

    public function parentService()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function parentServiceCategory()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }
    public function labs()
    {
        return $this->hasMany(LabsService::class, 'service_option_id');
    }
}
