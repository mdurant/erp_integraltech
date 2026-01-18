<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseConcept extends Model
{
    protected $fillable = [
        'name',
        'account_code',
        'status',
    ];

}
