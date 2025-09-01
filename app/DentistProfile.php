<?php

namespace App;

use Ap\Dentist;

use Illuminate\Database\Eloquent\Model;

class DentistProfile extends Model
{
    protected $fillable = [
        'detinst_id',
        'clinic_name',
        'locations',
        'payment_method_id',
        'is_active'
    ];

    public $timestamps = false;

    public function dentist()
    {
        return $this->belongsTo(Dentist::class);
    }
}
