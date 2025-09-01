<?php

namespace App;
use App\ServiceCategory;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'icon'
    ];
    public $timestamps = false;

    public function categories()
    {
        return $this->hasMany(ServiceCategory::class, 'service_id');
    }
}
