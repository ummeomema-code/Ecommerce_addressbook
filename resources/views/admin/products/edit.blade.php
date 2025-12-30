
@extends('../admin/dashboard')
@section('content')
<h1>Edit Product</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.update', $product->p_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="p_name" class="form-label">Product Name</label>
        <input type="text" name="p_name" id="p_name" class="form-control" value="{{ old('p_name', $product->p_name) }}" required>
    </div>

    <div class="mb-3">
        <label for="p_desc" class="form-label">Description</label>
        <textarea name="p_desc" id="p_desc" class="form-control" required>{{ old('p_desc', $product->p_desc) }}</textarea>
    </div>

    <div class="mb-3">
        <label for="p_price" class="form-label">Price</label>
        <input type="number" step="0.01" name="p_price" id="p_price" class="form-control" value="{{ old('p_price', $product->p_price) }}" required>
    </div>

    <div class="mb-3">
        <label for="p_image" class="form-label">Image</label>
        <input type="file" name="p_image" id="p_image" class="form-control">
        @if($product->p_image)
            <img src="{{ asset('storage/' . $product->p_image) }}" width="100" alt="Current Image" class="mt-2">
        @endif
    </div>

    <div class="mb-3">
        <label for="c_id" class="form-label">Category</label>
        <select name="c_id" id="c_id" class="form-control" required>
            <option value="">Select Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->c_id }}" {{ old('c_id', $product->c_id) == $category->c_id ? 'selected' : '' }}>
                    {{ $category->c_name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Update Product</button>
    <a href="{{ route('products.list') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
