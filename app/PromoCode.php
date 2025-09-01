<?php

namespace App;
use App\Lab;
use App\PromoCodeDentist;
use App\PromoCodeLab;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = [
        'lab_id',
        'target',
        'code',
        'discount',
        'exp_date'
    ];

    public $timestamps = true;

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }

    public function promoCodeDentists()
    {
        return $this->hasMany(PromoCodeDentist::class, 'promo_code_id');
    }

    public function promoCodeLabs()
    {
        return $this->hasMany(PromoCodeLab::class, 'promo_code_id');
    }
}
