@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Abaya & Sale Pricing</h5>
                <a href="{{ route('abayas.index') }}" class="btn btn-sm btn-light">Back</a>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('abayas.update', $abaya->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Select Category *</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $abaya->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Abaya Title *</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $abaya->title) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Regular Price (PKR) *</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $abaya->price) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-danger">Sale Price (PKR - Optional)</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price', $abaya->sale_price) }}" placeholder="Clear to remove sale">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Stock Quantity *</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', $abaya->stock) }}" min="0" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Fabric Type</label>
                            <input type="text" name="fabric" class="form-control" value="{{ old('fabric', $abaya->fabric) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Color</label>
                            <input type="text" name="color" class="form-control" value="{{ old('color', $abaya->color) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Badge Label</label>
                            <input type="text" name="badge" class="form-control" value="{{ old('badge', $abaya->badge) }}" placeholder="e.g. Best Seller">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Available Sizes</label>
                            <input type="text" name="sizes" class="form-control" value="{{ old('sizes', $abaya->sizes) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Upload New Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @if($abaya->image)
                                <div class="mt-2">
                                    <small class="text-muted d-block">Current Image:</small>
                                    <img src="{{ asset('storage/' . $abaya->image) }}" width="90" class="rounded mt-1">
                                </div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $abaya->description) }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="isFeaturedEdit" value="1" {{ old('is_featured', $abaya->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="isFeaturedEdit">Mark as Featured Abaya</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mt-4 py-2 fw-bold">Update Abaya</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
