<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseRequest; // <-- import du modèle PurchaseRequest
use App\Models\PurchaseOrder;   // <-- import du modèle PurchaseOrder

class DashboardController extends Controller
{
    public function index()
    {
        $totalDemands = PurchaseRequest::count(); // Total des demandes
        $totalPO = PurchaseOrder::where('status', 'validated')->count(); // Bons validés
        $myDemands = PurchaseRequest::where('requester_id', auth()->id())->count(); // Mes demandes

        return view('dashboard', compact('totalDemands', 'totalPO', 'myDemands'));
    }
}