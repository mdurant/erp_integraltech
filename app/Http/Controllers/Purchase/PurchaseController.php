<?php

namespace App\Http\Controllers\Purchase;
use App\Models\Purchase;
use App\Models\PurchaseDetail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('provider', 'purchaseDetails')->get();
        return view('purchases.index', compact('purchases'));
    }
}
