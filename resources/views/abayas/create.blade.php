@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add New Abaya to Alrimsh Store</h5>
                <a href="{{ route('abayas.index') }}" class="btn btn-sm btn-light">Back to Inventory</a>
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

                <form action="{{ route('abayas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Select Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Choose Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Abaya Title / Name *</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Black Pearl Emirati Abaya" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Regular Price (PKR) *</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" placeholder="e.g. 5500" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold text-danger">Sale Price (PKR - Optional)</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price') }}" placeholder="Leave blank if no sale">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Stock Quantity *</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', 10) }}" min="0" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Fabric Type</label>
                            <input type="text" name="fabric" class="form-control" value="{{ old('fabric') }}" placeholder="e.g. Korean Nida, Zoom">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Color</label>
                            <input type="text" name="color" class="form-control" value="{{ old('color') }}" placeholder="e.g. Jet Black, Emerald">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Badge Label (Optional)</label>
                            <input type="text" name="badge" class="form-control" value="{{ old('badge') }}" placeholder="e.g. New Arrival, Best Seller">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Available Sizes</label>
                            <input type="text" name="sizes" class="form-control" value="{{ old('sizes', '52, 54, 56, 58') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Abaya Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" rows="3" class="form-control" placeholder="Abaya details, embroidery work, matching hijab info...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="isFeaturedCreate" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="isFeaturedCreate">Mark as Featured Abaya</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 mt-4 py-2 fw-bold">Save & Publish Abaya</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
