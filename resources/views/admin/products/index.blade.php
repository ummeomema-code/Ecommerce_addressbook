
@extends('../admin/dashboard')
@section('content')
<h1>Products List</h1>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
        <tr>
            <td>{{ $product->p_id }}</td>
            <td>{{ $product->p_name }}</td>
            <td>{{ $product->category->c_name ?? 'N/A' }}</td>
            <td>{{ number_format($product->p_price, 2) }}</td>
            <td>
                @if($product->p_image)
                <img src="{{ asset('storage/products/'.$product->p_image) }}"
                width="70" height="70"
                style="object-fit:cover">
           
           
                @else
                    No Image
                @endif
            </td>
            <td>
                <a href="{{ route('products.edit', $product->p_id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('products.destroy', $product->p_id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                </form>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No Products Found</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $products->links() }}
@endsection
