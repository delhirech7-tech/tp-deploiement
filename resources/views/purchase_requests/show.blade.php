@extends('layouts.app')

@section('title', 'View Request')
@section('page-title', 'Request Details: ' . $purchaseRequest->reference)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Status: 
                    @if($purchaseRequest->status == 'draft') <span class="badge bg-secondary">Draft</span>
                    @elseif($purchaseRequest->status == 'submitted') <span class="badge bg-primary">Submitted</span>
                    @elseif($purchaseRequest->status == 'validated') <span class="badge bg-success">Validated</span>
                    @elseif($purchaseRequest->status == 'rejected') <span class="badge bg-danger">Rejected</span>
                    @endif
                </h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Requester</dt>
                    <dd class="col-sm-8">{{ $purchaseRequest->requester->name }}</dd>

                    <dt class="col-sm-4">Product</dt>
                    <dd class="col-sm-8">{{ $purchaseRequest->product->name }}</dd>

                    <dt class="col-sm-4">Quantity</dt>
                    <dd class="col-sm-8">{{ $purchaseRequest->quantity }}</dd>

                    <dt class="col-sm-4">Unit Price</dt>
                    <dd class="col-sm-8">{{ number_format($purchaseRequest->product->unit_price, 2) }} €</dd>
                    
                    <dt class="col-sm-4">Total Estimated</dt>
                    <dd class="col-sm-8">{{ number_format($purchaseRequest->product->unit_price * $purchaseRequest->quantity, 2) }} €</dd>

                    <dt class="col-sm-4">Justification</dt>
                    <dd class="col-sm-8">{{ $purchaseRequest->justification }}</dd>

                    <dt class="col-sm-4">Attachment</dt>
                    <dd class="col-sm-8">
                         @if($purchaseRequest->attachment)
                            <a href="{{ Storage::url($purchaseRequest->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-pdf"></i> Download PDF
                            </a>
                        @else
                            None
                        @endif
                    </dd>
                </dl>
            </div>
            <div class="card-footer">
                @if(Auth::user()->role == 'employee' && $purchaseRequest->status == 'draft')
                    <form action="{{ route('purchase_requests.submit', $purchaseRequest) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-warning">Submit for Approval</button>
                    </form>
                @endif

                @if(in_array(Auth::user()->role, ['admin', 'manager']) && $purchaseRequest->status == 'submitted')
                    <form action="{{ route('purchase_requests.approve', $purchaseRequest) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">Approve</button>
                    </form>
                    <form action="{{ route('purchase_requests.reject', $purchaseRequest) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </form>
                @endif

                <a href="{{ route('purchase_requests.index') }}" class="btn btn-default float-right">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection