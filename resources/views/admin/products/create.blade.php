
@extends('../admin/dashboard')
@section('content')
<h1>Add New Product</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>s
@endif

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="p_name" class="form-label">Product Name</label>
        <input type="text" name="p_name" id="p_name" class="form-control" value="{{ old('p_name') }}" required>
    </div>

    <div class="mb-3">
        <label for="p_desc" class="form-label">Description</label>
        <textarea name="p_desc" id="p_desc" class="form-control" required>{{ old('p_desc') }}</textarea>
    </div>

    <div class="mb-3">
        <label for="p_price" class="form-label">Price</label>
        <input type="number" step="0.01" name="p_price" id="p_price" class="form-control" value="{{ old('p_price') }}" required>
    </div>

    <div class="mb-3">
        <label for="p_image" class="form-label">Image</label>
        <input type="file" name="p_image" id="p_image" class="form-control">
    </div>

    <div class="mb-3">
        <label for="c_id" class="form-label">Category</label>
        <select name="c_id" id="c_id" class="form-control" required>
            <option value="">Select Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->c_id }}" {{ old('c_id') == $category->c_id ? 'selected' : '' }}>
                    {{ $category->c_name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Save Product</button>
    <a href="{{ route('products.list') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
