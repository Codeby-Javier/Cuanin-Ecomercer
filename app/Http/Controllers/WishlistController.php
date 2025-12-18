<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    protected function getCart()
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }
        
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }

    public function index()
    {
        try {
            $cart = $this->getCart()->load('items.produk.images', 'items.produk.seller');
            // group by seller for checkout
            $grouped = $cart->items->groupBy(fn($i) => $i->produk->seller->id);
            return view('wishlist.index', compact('cart', 'grouped'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memuat wishlist');
        }
    }

    public function store(Request $request, Produk $produk)
    {
        // Validasi stok produk
        $qty = max(1, (int) $request->input('qty', 1));
        if ($produk->stok < $qty) {
            return back()->with('error', 'Stok produk tidak mencukupi');
        }
        
        $cart = $this->getCart();
        
        // Cek apakah produk sudah ada di wishlist
        $existingItem = $cart->items()->where('produk_id', $produk->id)->first();
        
        if ($existingItem) {
            // Validasi total quantity tidak melebihi stok
            if ($existingItem->qty + $qty > $produk->stok) {
                return back()->with('error', 'Total quantity melebihi stok yang tersedia');
            }
            // Jika sudah ada, tambahkan quantity
            $existingItem->qty += $qty;
            $existingItem->save();
            return back()->with('success', 'Produk berhasil ditambahkan ke wishlist');
        } else {
            // Jika belum ada, buat item baru
            $cart->items()->create([
                'produk_id' => $produk->id,
                'qty' => $qty,
            ]);
            return back()->with('success', 'Produk berhasil ditambahkan ke wishlist');
        }
    }

    public function destroy(CartItem $item)
    {
        try {
            // Validasi kepemilikan cart
            if ($item->cart->user_id != Auth::id()) {
                return back()->with('error', 'Item tidak ditemukan dalam wishlist Anda');
            }
            
            $item->delete();
            return back()->with('success', 'Item berhasil dihapus dari wishlist');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus item dari wishlist');
        }
    }
}


