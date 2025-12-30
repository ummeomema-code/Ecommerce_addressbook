<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // List all products with pagination
    public function listProducts()
    {
        $products = Product::with('category')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    // Show product creation form
    public function showCreateForm()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // Store new product
    public function saveNewProduct(Request $request)
    {
        $request->validate([
            'p_name' => 'required|string|max:255',
            'p_desc' => 'required|string',
            'p_price' => 'required|numeric',
            'p_image' => 'nullable|image|max:2048',
            'c_id' => 'required|exists:categories,c_id',
        ]);

        $data = $request->only(['p_name', 'p_desc', 'p_price', 'c_id']);

        if ($request->hasFile('p_image')) {
            $imagePath = $request->file('p_image')->store('products', 'public');
            $data['p_image'] = $imagePath;
        }

        Product::create($data);

        return redirect('/products')->with('success', 'Product created successfully.');
    }

    // Show edit form
    public function showEditForm($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Update product
    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'p_name' => 'required|string|max:255',
            'p_desc' => 'required|string',
            'p_price' => 'required|numeric',
            'p_image' => 'nullable|image|max:2048',
            'c_id' => 'required|exists:categories,c_id',
        ]);

        $product = Product::findOrFail($id);

        $data = $request->only(['p_name', 'p_desc', 'p_price', 'c_id']);

        if ($request->hasFile('p_image')) {
            if ($product->p_image && \Storage::disk('public')->exists($product->p_image)) {
                \Storage::disk('public')->delete($product->p_image);
            }
            $imagePath = $request->file('p_image')->store('products', 'public');
            $data['p_image'] = $imagePath;
        }

        $product->update($data);

        return redirect('/products')->with('success', 'Product updated successfully.');
    }

    // Delete product
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->p_image && \Storage::disk('public')->exists($product->p_image)) {
            \Storage::disk('public')->delete($product->p_image);
        }

        $product->delete();

        return redirect('/products')->with('success', 'Product deleted successfully.');
    }
}
