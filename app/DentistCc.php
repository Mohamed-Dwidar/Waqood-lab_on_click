<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DentistCc extends Model
{
    protected $fillable = [
        'detinst_id',
        'cc_name',
        'cc_number',
        'cc_type',
        'cc_exp_date',
        'cc_cvv'
    ];

    public $timestamps = true;

    public function dentist()
    {
        return $this->belongsTo(Dentist::class);
    }
    //
}
