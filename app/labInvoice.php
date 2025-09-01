<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LabInvoice extends Model
{
    protected $fillable = [
        'lab_id',
        'order_id',
        'invoice_status_id',
        'total_amount',
        'loc_fees',
        'net_amount',
        'pay_date',
        'transaction_nu',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function status()
    {
        return $this->belongsTo(InvoiceStatus::class, 'invoice_status_id');
    }
}
