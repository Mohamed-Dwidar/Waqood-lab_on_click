<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\PromoCode;
use App\Lab;

class PromoCodeLab extends Model
{
    protected $fillable = [
        'promo_code_id',
        'lab_id',
        'used_times'
    ];

    public $timestamps = false;

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }
}
