@extends("../user/dashboard")

@section('content')
<div class="container">
    <h2 class="mb-4">Your Cart</h2>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($cartItems->isEmpty())
        <div class="alert alert-info">
            Your cart is empty. <a href="{{ route('shop') }}">Go shopping</a>.
        </div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price (Each)</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp

                @foreach ($cartItems as $item)
                    @php
                        $itemTotal = $item->p_price * $item->quantity;
                        $grandTotal += $itemTotal;
                    @endphp
                    <tr>
                        <td>
                            @if($item->p_image)
                                <img src="{{ asset('storage/' . $item->p_image) }}" width="60" height="60">
                            @else
                                <span>No Image</span>
                            @endif
                        </td>
                        <td>{{ $item->p_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs. {{ number_format($item->p_price, 2) }}</td>
                        <td>Rs. {{ number_format($itemTotal, 2) }}</td>
                    </tr>
                @endforeach

                <!-- Grand Total Row -->
                <tr>
                    <td colspan="4" class="text-end"><strong>Grand Total</strong></td>
                    <td><strong>Rs. {{ number_format($grandTotal, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Checkout Button -->
        <div class="text-end">
            <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
        </div>
    @endif
</div>
@endsection
