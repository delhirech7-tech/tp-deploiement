@extends('layouts.app')

@section('title', 'Purchase Requests')
@section('page-title', 'Purchase Requests')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Requests</h3>
        
        <div class="card-tools">
            <a href="{{ route('purchase_requests.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> New Request
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger m-3">{{ session('error') }}</div>
        @endif
        <table class="table table-striped projects">
            <thead>
                <tr>
                    <th>Ref</th>
                    <th>Requester</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Attachment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $pr)
                <tr>
                    <td>{{ $pr->reference }}</td>
                    <td>{{ $pr->requester->name }}</td>
                    <td>{{ $pr->product->name }}</td>
                    <td>{{ $pr->quantity }}</td>
                    <td>
                        @if($pr->status == 'draft')
                            <span class="badge bg-secondary">Draft</span>
                        @elseif($pr->status == 'submitted')
                            <span class="badge bg-primary">Submitted</span>
                        @elseif($pr->status == 'validated')
                            <span class="badge bg-success">Validated</span>
                        @elseif($pr->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td>
                        @if($pr->attachment)
                            <a href="{{ Storage::url($pr->attachment) }}" target="_blank">View PDF</a>
                        @else
                            -
                        @endif
                    </td>
                    <td class="project-actions text-right">
                        <a class="btn btn-primary btn-sm" href="{{ route('purchase_requests.show', $pr) }}">
                            <i class="bi bi-folder"></i> View
                        </a>
                        @if($pr->status == 'draft' && Auth::id() == $pr->requester_id)
                        <a class="btn btn-info btn-sm" href="{{ route('purchase_requests.edit', $pr) }}">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('purchase_requests.destroy', $pr) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        <form action="{{ route('purchase_requests.submit', $pr) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-sm">
                                <i class="bi bi-send"></i> Submit
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $requests->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection