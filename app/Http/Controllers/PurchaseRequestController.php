<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Http\Requests\StorePurchaseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class PurchaseRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'employee') {
            $requests = PurchaseRequest::where('requester_id', $user->id)->with('product')->latest()->paginate(10);
        } else {
            // Admin or Manager see all
            $requests = PurchaseRequest::with(['requester', 'product'])->latest()->paginate(10);
        }
        return view('purchase_requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('purchase_requests.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePurchaseRequest $request)
    {
        $data = $request->validated();

        // Handle File Upload
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('pr', 'public');
        }

        // Generate Reference
        $data['reference'] = 'PR-' . date('Y') . '-' . strtoupper(Str::random(5));
        $data['requester_id'] = Auth::id();
        $data['status'] = 'draft'; 

        PurchaseRequest::create($data);

        return redirect()->route('purchase_requests.index')->with('success', 'Purchase Request created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseRequest $purchaseRequest)
    {
        // Check access
        if (Auth::user()->role === 'employee' && $purchaseRequest->requester_id !== Auth::id()) {
            abort(403);
        }
        return view('purchase_requests.show', compact('purchaseRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'draft') {
            return redirect()->back()->with('error', 'Cannot edit submitted request.');
        }
        if (Auth::user()->role === 'employee' && $purchaseRequest->requester_id !== Auth::id()) {
            abort(403);
        }
        $products = Product::all();
        return view('purchase_requests.edit', compact('purchaseRequest', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePurchaseRequest $request, PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'draft') {
            return redirect()->back()->with('error', 'Cannot update submitted request.');
        }
        
        $data = $request->validated();
        
        if ($request->hasFile('attachment')) {
             $data['attachment'] = $request->file('attachment')->store('pr', 'public');
        }

        $purchaseRequest->update($data);
        return redirect()->route('purchase_requests.index')->with('success', 'Purchase Request updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'draft') {
             return redirect()->back()->with('error', 'Cannot delete active request.');
        }
        $purchaseRequest->delete();
        return redirect()->route('purchase_requests.index')->with('success', 'Request deleted.');
    }

     // Custom Actions for Employee
    public function submit(PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'draft') {
            return back()->with('error', 'Request already submitted.');
        }
        $purchaseRequest->update(['status' => 'submitted']);
        return back()->with('success', 'Request submitted for approval.');
    }

    // Custom Actions for Manager/Admin
    public function approve(PurchaseRequest $purchaseRequest)
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403);
        }
        
        if ($purchaseRequest->status !== 'submitted') {
            return back()->with('error', 'Request must be submitted first.');
        }

        $purchaseRequest->update(['status' => 'validated']);

        // Generate Purchase Order automatically
        $productPrice = $purchaseRequest->product->unit_price;
        $total = $productPrice * $purchaseRequest->quantity;

        PurchaseOrder::create([
            'order_number' => 'PO-' . date('Y') . '-' . strtoupper(Str::random(5)),
            'purchase_request_id' => $purchaseRequest->id,
            'total_amount' => $total,
        ]);

        return back()->with('success', 'Request approved and Purchase Order generated.');
    }

    public function reject(PurchaseRequest $purchaseRequest)
    {
        if (!in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403);
        }

        $purchaseRequest->update(['status' => 'rejected']);
        return back()->with('success', 'Request rejected.');
    }
}