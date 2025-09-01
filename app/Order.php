<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Status;
use App\Dentist;
use App\DentistProfile;
use App\Lab;
use App\Technician;
use App\OrderService;

class Order extends Model
{
    protected $fillable = [
        'order_nu',
        'status_id',
        'dentist_id',
        'profile_id',
        'lab_id',
        'technician_id',
        'patient_id',
        'patient_f_name',
        'patient_l_name',
        'patient_gender',
        'due_date',
        'next_appointment',
        'location',
        'total_amount'
    ];

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function dentist()
    {
        return $this->belongsTo(Dentist::class, 'dentist_id')->orderBy('first_name', 'asc');
    }

    public function profile()
    {
        return $this->belongsTo(DentistProfile::class, 'profile_id');
    }

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id')->orderBy('name', 'asc');
    }

    public function technician()
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }


    public function orderServices()
    {
        return $this->hasMany(OrderService::class, 'order_id')->orderBy('service_id', 'asc');
    }


    public function logs()
    {
        return $this->hasMany(OrderLog::class, 'order_id');
    }


    public function invoice()
    {
        // return $this->hasMany(OrderService::class, 'order_id')->orderBy('service_id', 'asc');
        return $this->hasOne(LabInvoice::class, 'order_id');
    }
    

    
}
