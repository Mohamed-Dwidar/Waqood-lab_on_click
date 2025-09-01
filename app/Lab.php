<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\user;
use App\Order;
use App\LabInvoice;
use App\LabsService;

class Lab extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'user_id',
        'name',
        'first_name',
        'last_name',
        'logo',
        'address',
        'lat_lng',
        'have_delivery',
        'license',
        'commercial_reg',
        'national_id',
        'commission',
        'contract',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'bank_iban_number',
        'status_id'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function services()
    {
        return $this->hasMany(LabsService::class, 'lab_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'lab_id');
    }

    public function invoices()
    {
        return $this->hasMany(LabInvoice::class, 'lab_id');
    }
}
