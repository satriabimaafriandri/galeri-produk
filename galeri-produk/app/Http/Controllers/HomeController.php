<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Comment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $products = Product::latest()->get();
        return view('home', compact('products'));
    }

    public function show($id) {
        $product = Product::with('comments.user')->findOrFail($id);
        return view('show', compact('product'));
    }

    public function comment(Request $request, $id) {
        $request->validate(['content' => 'required']);
        Comment::create(['user_id' => auth()->id(), 'product_id' => $id, 'content' => $request->content]);
        return back();
    }
}
