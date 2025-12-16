<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // 🧾 DASHBOARD → daftar produk
    public function dashboard(Request $request)
    {
        $products = Product::all();

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn ($i) =>
            $i->product->price * $i->quantity
        );

        $step = $request->get('step', 'cart'); // cart | payment

        return view('user.dashboard', compact(
            'products',
            'cartItems',
            'total',
            'step'
        ));
    }

    // 🛒 CART PAGE
    public function cart()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn ($item) =>
            $item->product->price * $item->quantity
        );

        return view('user.cart', compact('cartItems', 'total'));
    }

    // ➕ TAMBAH KE CART
    public function add(Product $product)
    {
        DB::beginTransaction();

        try {
            // cek stok produk
            if ($product->stock < 1) {
                throw new \Exception('Stok produk habis');
            }

            // kurangi stok produk
            $product->decrement('stock');

            // masukkan ke cart
            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            if ($cart) {
                $cart->increment('quantity');
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => 1
                ]);
            }

            DB::commit();
            return back();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // ➖ KURANGI QTY
    public function decrease(Cart $cart)
    {
        DB::beginTransaction();

        try {
            // kembalikan stok produk
            $cart->product->increment('stock');

            if ($cart->quantity > 1) {
                $cart->decrement('quantity');
            } else {
                $cart->delete();
            }

            DB::commit();
            return back();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengurangi cart');
        }
    }

    // ❌ HAPUS ITEM CART
    public function remove(Cart $cart)
    {
        DB::beginTransaction();

        try {
            // kembalikan stok produk sesuai qty
            $cart->product->increment('stock', $cart->quantity);

            $cart->delete();

            DB::commit();
            return back();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus cart');
        }
    }
}
