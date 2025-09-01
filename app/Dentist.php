<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\DentistClinic;
use App\DentistStatus;
use App\DentistCc;

class Dentist extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'img',
        'status_id'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function status()
    {
        return $this->belongsTo(DentistStatus::class, 'status_id');
    }

    public function profiles()
    {
        return $this->hasMany(DentistProfile::class, 'dentist_id');
    }

    public function paymentCards()
    {
        return $this->hasMany(DentistCc::class, 'dentist_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'dentist_id');
    }

    
}
