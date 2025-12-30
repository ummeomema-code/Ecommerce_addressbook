@extends("../user/dashboard")

@section('content')

@if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Order Placed',
            text: "{{ session('success') }}",
            timer: 4000,
            timerProgressBar: true,
            showConfirmButton: false,
        });
    </script>
@endif

@if(session('error'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: "{{ session('error') }}",
            timer: 4000,
            timerProgressBar: true,
            showConfirmButton: false,
        });
    </script>
@endif

<div class="container">
    <h2 class="mb-4">Checkout</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('shop') }}" class="btn btn-primary">Continue Shopping</a>
        </div>
    @else
        <form action="{{ route('place.order') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="customer_name" class="form-label">Full Name</label>
                <input type="text" name="customer_name" id="customer_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Delivery Address</label>
                <textarea name="address" id="address" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone" id="phone" class="form-control" required>
            </div>

            <h4>Order Summary:</h4>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price (Each)</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $item)
                        <tr>
                            <td>{{ $item->p_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rs. {{ number_format($item->p_price, 2) }}</td>
                            <td>Rs. {{ number_format($item->p_price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="3" class="text-end"><strong>Grand Total:</strong></td>
                        <td><strong>Rs. {{ number_format($grandTotal, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <input type="hidden" name="total" value="{{ $grandTotal }}">

            <div class="text-end">
                <button type="submit" class="btn btn-success">Place Order</button>
            </div>
        </form>
    @endif
</div>
@endsection
