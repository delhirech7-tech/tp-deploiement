@extends('layouts.app')

@section('title', 'Edit Request')
@section('page-title', 'Edit Purchase Request')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Edit Request</h3>
            </div>
            <form action="{{ route('purchase_requests.update', $purchaseRequest) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="product_id">Product</label>
                        <select id="product_id" name="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" 
                                    {{ old('product_id', $purchaseRequest->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $purchaseRequest->quantity) }}" min="1" required>
                        @error('quantity') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="justification">Justification</label>
                        <textarea id="justification" name="justification" class="form-control @error('justification') is-invalid @enderror" rows="3" required>{{ old('justification', $purchaseRequest->justification) }}</textarea>
                        @error('justification') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                         <label for="attachment">Attachment (Leave empty to keep current)</label>
                         <input type="file" id="attachment" name="attachment" class="form-control @error('attachment') is-invalid @enderror" accept=".pdf">
                         @if($purchaseRequest->attachment)
                            <small class="text-muted">Current file: <a href="{{ Storage::url($purchaseRequest->attachment) }}" target="_blank">View</a></small>
                         @endif
                         @error('attachment') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('purchase_requests.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success float-right">Update Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection