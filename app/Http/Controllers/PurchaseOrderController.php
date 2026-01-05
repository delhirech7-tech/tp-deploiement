<?php

// Ce contrôleur gère les opérations CRUD pour les commandes d'achat.

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = PurchaseOrder::with('purchaseRequest.requester')->latest()->paginate(10);
        return view('purchase_orders.index', compact('orders'));
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
         return view('purchase_orders.show', compact('purchaseOrder'));
    }
}