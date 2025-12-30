@extends('../admin/dashboard')

@section('content')

<style>
    /* Container */
    .category-form-container {
        max-width: 400px;
        margin-top: 30px;
        font-family: Arial, sans-serif;
        color: #a70000;
    }

    /* Heading */
    .category-form-container h1 {
        color: #a70000;
        margin-bottom: 20px;
        font-weight: 700;
    }

    /* Error box */
    .error-box {
        color: #f0e9e9;
        background-color: rgb(150, 15, 15);
        padding: 12px 15px;
        border: 1px solid #a70000;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .error-box ul {
        margin: 0;
        padding-left: 20px;
    }

    /* Labels */
    label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
    }

    /* Input field */
    input[type="text"] {
        width: 100%;
        padding: 10px;
        font-size: 16px;
        border: 2px solid black;
        border-radius: 5px;
        color: black;
        box-sizing: border-box;
        transition: border-color 0.3s ease;
    }

    input[type="text"]:focus {
        outline: none;
        border-color: red;
    }

    /* Button */
    .btn-submit {
        background-color: rgb(110, 19, 19);
        color: rgb(0, 0, 0);
        border: none;
        padding: 12px 25px;
        font-weight: 700;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .btn-submit:hover {
        background-color: rgb(0, 0, 0);
        color: rgb(180, 30, 30);
    }

    /* Back link */
    .back-link {
        margin-left: 20px;
        font-weight: 600;
        color: black;
        text-decoration: none;
        vertical-align: middle;
        transition: color 0.3s ease;
    }

    .back-link:hover {
        color: red;
    }
</style>

<div class="category-form-container">
    <h1>Create New Category</h1>

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST" novalidate>
        @csrf

        <label for="c_name">Category Name:</label>
        <input type="text" id="c_name" name="c_name" value="{{ old('c_name') }}" required autofocus>

        <button type="submit" class="btn-submit">Create</button>
        <a href="{{ route('categories.index') }}" class="back-link">Back to list</a>
    </form>
</div>

@endsection
