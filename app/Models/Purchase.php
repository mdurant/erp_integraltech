<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'provider_id',
        'purchase_date',
        'folio',
        'period_book',
        'glosa',
        'purchase_type_id',
    ];

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function purchaseType()
    {
        return $this->belongsTo(PurchaseType::class);
    }
    
    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

}