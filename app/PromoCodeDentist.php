<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\PromoCode;
use App\Dentist;

class PromoCodeDentist extends Model
{
    protected $fillable = [
        'promo_code_id',
        'dentist_id',
        'used_times'
    ];

    public $timestamps = false;

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }

    public function dentist()
    {
        return $this->belongsTo(Dentist::class, 'dentist_id');
    }
}
