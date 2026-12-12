@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Add New Category</h5>
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-light">View All</a>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Emirati Luxury Abayas" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Save Category</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection