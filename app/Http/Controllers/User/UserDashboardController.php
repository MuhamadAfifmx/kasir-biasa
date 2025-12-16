<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->category;
        $search     = $request->search;

        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'LIKE', $search . '%'); // A-Z search
            })
            ->orderBy('name')
            ->get();

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(fn ($item) =>
            $item->product->price * $item->quantity
        );

        $step = $request->get('step', 'cart');

        return view('user.dashboard', compact(
            'products',
            'categories',
            'cartItems',
            'total',
            'step'
        ));
    }
}
