@extends("../user/dashboard")
@section("content")


   <style>
    .product-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        padding: 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: box-shadow 0.3s ease;
        position: relative;
    }
    .product-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .product-img-wrapper {
        width: 100%;
        max-width: 300px;
        aspect-ratio: 1 / 1; /* image wrapper ko square banayega */
        overflow: hidden;
        border-radius: 10px;
        margin-bottom: 12px;
        position: relative;
    }
    .product-card img {
        width: 100%;
        height: 100%; /* pura wrapper fill karega */
        object-fit: cover;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }
    .product-card:hover img {
        transform: scale(1.05);
    }
    .product-info {
        width: 100%;
        text-align: left;
        padding: 0 10px;
    }
    .product-category {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 4px;
        text-transform: capitalize;
    }
    .product-name {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 8px;
        color: #222;
        line-height: 1.3;
    }
    .product-price {
        font-weight: 700;
        font-size: 1.3rem;
        color: #7c3aed;
        margin-bottom: 10px;
    }
    .add-to-cart-btn {
    background: #8b5cf6; /* soft purple (#8b5cf6) — same as your image */
    border: none;
    color: white;
    padding: 10px 18px;
    font-size: 0.95rem;
    font-weight: 600;
    border-radius: 50px; /* rounded like capsule */
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    transition: background 0.3s ease;
}

.add-to-cart-btn:hover {
    background: #7c3aed; /* darker purple hover */
}

    .quantity-input {
        width: 60px;
        padding: 6px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        text-align: center;
        margin-right: 10px;
        font-size: 1rem;
    }
    .form-row {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
    }
    label[for^="quantity-"] {
        font-weight: 600;
        margin-right: 8px;
        font-size: 1rem;
        color: #444;
    }
</style>



<div class="row g-4 justify-content-center">
    @foreach ($products as $product)
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-8">
            <div class="product-card">
                <div class="product-img-wrapper">
                    <img 
                        src="{{ asset('storage/' . $product->p_image) }}" 
                        alt="{{ $product->p_name }}" 
                        class="img-fluid"
                    >
                </div>
                <div class="product-info">
                    <p class="product-category">{{ $product->category ? $product->category->c_name : 'Uncategorized' }}</p>
                    <h5 class="product-name">{{ $product->p_name }}</h5>
                    <div class="product-price">PKR {{ number_format($product->p_price) }}</div>

                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <div class="form-row">
                            <label for="quantity-{{ $product->p_id }}">Qty:</label>
                            <input 
                                id="quantity-{{ $product->p_id }}" 
                                type="number" 
                                name="quantity" 
                                value="1" 
                                min="1" 
                                class="quantity-input"
                            >
                        </div>
                        <input type="hidden" name="product_id" value="{{ $product->p_id }}">
                        <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection
