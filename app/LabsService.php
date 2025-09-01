<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LabsService extends Model
{
    protected $fillable = [
        'lab_id',
        'service_option_id',
        'est_time',
        'price ',
        'is_available'
    ];

    public $timestamps = false;
}
