<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    protected $fillable = [
        'purchase_id',
        'purchase_concept_id',
        'quantity',
        'unit_measure',
        'unit_price',
        'discount_percent',
        'discount_amount',
        'total',
        'net_total',
        'exempt_amount',
        'iva_percent',
        'iva_amount',
        'document_total',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function purchaseConcept()
    {
        return $this->belongsTo(PurchaseConcept::class);
    }
}
