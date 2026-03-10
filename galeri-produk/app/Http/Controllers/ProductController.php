<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create() { return view('admin.products.create'); }

    public function store(Request $request) {
        $request->validate(['title' => 'required', 'image' => 'required|image|mimes:jpeg,png,jpg']);
        $imagePath = $request->file('image')->store('products', 'public');
        Product::create(['title' => $request->title, 'description' => $request->description, 'image' => $imagePath]);
        return redirect('/admin/products');
    }

    public function edit(Product $product) { return view('admin.products.edit', compact('product')); }

    public function update(Request $request, Product $product) {
        $request->validate(['title' => 'required', 'image' => 'nullable|image']);
        $data = ['title' => $request->title, 'description' => $request->description];
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return redirect('/admin/products');
    }

    public function destroy(Product $product) {
        Storage::disk('public')->delete($product->image);
        $product->delete();
        return redirect('/admin/products');
    }
}
