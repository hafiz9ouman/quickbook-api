<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_id',
        'txn_date',
        'vendor_name',
        'total_amt',
        'status'
    ];
}
