@extends('../admin/dashboard')

@section('content')

<style>
    /* Container */
    .edit-category-container {
        max-width: 400px;
        margin-top: 30px;
        font-family: Arial, sans-serif;
        color: white;
        background-color: #222;
        padding: 20px;
        border-radius: 8px;
    }

    h1 {
        color: white;
        margin-bottom: 20px;
        font-weight: 700;
    }

    /* Error messages */
    .error-messages {
        background-color: #600;
        border: 1px solid #900;
        color: #ff6b6b;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    /* Form label */
    label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: white;
    }

    /* Input field */
    input[type="text"] {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid red;
        border-radius: 5px;
        background-color: #333;
        color: white;
        font-size: 16px;
        margin-bottom: 20px;
        box-sizing: border-box;
    }

    input[type="text"]::placeholder {
        color: #bbb;
    }

    /* Buttons */
    button, 
    a.button-link {
        display: inline-block;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
        border: none;
    }

    button {
        background-color: black;
        color: red;
        margin-right: 15px;
    }

    button:hover {
        background-color: red;
        color: black;
    }

    a.button-link {
        background-color: transparent;
        color: red;
        border: 2px solid red;
    }

    a.button-link:hover {
        background-color: red;
        color: black;
        border-color: black;
    }
</style>

<div class="edit-category-container">
    <h1>Edit Category</h1>

    @if ($errors->any())
        <div class="error-messages">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->c_id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label for="c_name">Category Name:</label>
        <input 
            type="text" 
            name="c_name" 
            id="c_name" 
            value="{{ old('c_name', $category->c_name) }}" 
            required
            placeholder="Enter category name"
        >
        
        <button type="submit">Update</button>
        <a href="{{ route('categories.index') }}" class="button-link">Back to list</a>
    </form>
</div>

@endsection
