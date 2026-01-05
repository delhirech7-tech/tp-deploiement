@extends('layouts.app')

@section('title', 'Purchase Orders')
@section('page-title', 'Purchase Orders')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Orders</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped projects">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>PR Reference</th>
                    <th>Requester</th>
                    <th>Total Amount</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $po)
                <tr>
                    <td>{{ $po->order_number }}</td>
                    <td>{{ $po->purchaseRequest->reference }}</td>
                    <td>{{ $po->purchaseRequest->requester->name }}</td>
                    <td>{{ number_format($po->total_amount, 2) }} €</td>
                    <td>{{ $po->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="#">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No orders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection