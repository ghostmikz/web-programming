<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_from',
        'transaction_to',
        'transaction_amount',
        'transaction_description',
    ];
}
