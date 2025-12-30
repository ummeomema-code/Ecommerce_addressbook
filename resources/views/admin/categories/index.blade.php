@extends('../admin/dashboard')

@section('content')

<style>
    /* Container */
    .categories-container {
        max-width: 800px;
        margin-top: 30px;
        font-family: Arial, sans-serif;
        color: #222;
    }

    h1 {
        margin-bottom: 20px;
        font-weight: 700;
        color: rgb(238, 232, 232);
    }

    /* Create button/link */
    .create-link {
        display: inline-block;
        margin-bottom: 20px;
        background-color: black;
        color: red;
        padding: 10px 18px;
        font-weight: 600;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .create-link:hover {
        background-color: red;
        color: black;
    }

    /* Success message */
    .success-message {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    /* Table styles */
    table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
    }

    thead {
        background-color: black;
        color: red;
    }

    th, td {
       
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
        color: white!important;
    }

    /* Hover effect removed */
    /* tbody tr:hover {
        background-color: #f9f9f9;
    } */

    /* Action links */
    .action-links a,
    .action-links button {
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        margin-right: 8px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .action-links a {
        background-color: black;
        color: red;
    }

    .action-links a:hover {
        background-color: red;
        color: black;
    }

    .action-links button {
        background-color: #e74c3c; /* red-ish */
        color: white;
    }

    .action-links button:hover {
        background-color: #c0392b;
    }

    /* Inline form */
    form {
        display: inline;
    }
</style>

<div class="categories-container">
    <h1>Categories</h1>

    <a href="{{ route('categories.create') }}" class="create-link">Create New Category</a>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->c_id }}</td>
                    <td>{{ $category->c_name }}</td>
                    <td class="action-links">
                        <a href="{{ route('categories.edit', $category->c_id) }}">Edit</a>

                        <form action="{{ route('categories.destroy', $category->c_id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
