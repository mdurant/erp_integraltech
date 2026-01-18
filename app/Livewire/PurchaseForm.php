<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\PurchaseType;
use App\Models\PurchaseConcept;
use App\Models\CustomerProvider;

class PurchaseForm extends Component
{
    public $providers;
    public $purchaseTypes;
    public $purchaseConcepts;

    public $purchase = [
        'provider_id' => '',
        'purchase_date' => '',
        'folio' => '',
        'period_book' => '',
        'glosa' => '',
        'purchase_type_id' => '',
    ];

    public $details = [];
    public $providerData = [];

    protected $rules = [
        'purchase.provider_id' => 'required|exists:providers,id',
        'purchase.purchase_date' => 'required|date',
        'purchase.folio' => 'required|string|max:50',
        'purchase.period_book' => 'required|date_format:Y-m',
        'purchase.glosa' => 'nullable|string|max:500',
        'purchase.purchase_type_id' => 'required|exists:purchase_types,id',
        'details.*.purchase_concept_id' => 'required|exists:purchase_concepts,id',
        'details.*.quantity' => 'required|integer|min:1',
        'details.*.unit_measure' => 'required|string|max:20',
        'details.*.unit_price' => 'required|numeric|min:0',
        'details.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        'details.*.discount_amount' => 'nullable|numeric|min:0',
    ];

    public function mount()
    {
        $this->providers = CustomerProvider::all();
        $this->purchaseTypes = PurchaseType::all();
        $this->purchaseConcepts = PurchaseConcept::all();
        $this->purchase['purchase_date'] = now()->format('Y-m-d');
        $this->purchase['period_book'] = now()->format('Y-m');
    }

    public function updatedPurchaseProviderId($value)
    {
        $provider = CustomerProvider::find($value);
        if ($provider) {
            $this->providerData = [
                'giro' => $provider->giro,
                'direccion' => $provider->direccion,
                'comuna' => $provider->comuna,
                'ciudad' => $provider->ciudad,
            ];
        }
    }

    public function addDetail()
    {
        $this->details[] = [
            'purchase_concept_id' => '',
            'quantity' => 1,
            'unit_measure' => 'UN',
            'unit_price' => 0,
            'discount_percent' => 0,
            'discount_amount' => 0,
            'total' => 0,
            'net_total' => 0,
            'exempt_amount' => 0,
            'iva_percent' => 19,
            'iva_amount' => 0,
            'document_total' => 0,
        ];
    }

    public function updatedDetails($value, $index)
    {
        $detail = $this->details[$index];
        $this->calculateDetail($index, $detail);
    }

    public function calculateDetail($index, $detail)
    {
        $quantity = $detail['quantity'];
        $unitPrice = $detail['unit_price'];
        $discountPercent = $detail['discount_percent'] ?? 0;
        $discountAmount = $detail['discount_amount'] ?? 0;
        $ivaPercent = $detail['iva_percent'] ?? 19;

        $subtotal = $quantity * $unitPrice;
        $discount = $discountPercent > 0 ? ($subtotal * $discountPercent / 100) : $discountAmount;
        $total = $subtotal - $discount;
        $ivaAmount = $total * ($ivaPercent / 100);
        $netTotal = $total + $ivaAmount;

        $this->details[$index] = array_merge($detail, [
            'total' => $total,
            'net_total' => $netTotal,
            'iva_amount' => $ivaAmount,
            'document_total' => $netTotal,
        ]);
    }

    public function removeDetail($index)
    {
        unset($this->details[$index]);
        $this->details = array_values($this->details);
    }

    public function save()
    {
        $this->validate();

        $purchase = Purchase::create($this->purchase);
        foreach ($this->details as $detail) {
            $purchase->purchaseDetails()->create($detail);
        }

        session()->flash('message', 'Compra registrada exitosamente.');
        $this->reset(['purchase', 'details', 'providerData']);
        $this->mount();
    }

    public function render()
    {
        return view('livewire.purchase-form');
    }
}
