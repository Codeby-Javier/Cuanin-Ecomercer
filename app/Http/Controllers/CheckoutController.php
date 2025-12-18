<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipment;
use App\Models\Rating;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    protected function getCart()
    {
        return Cart::with('items.produk.seller')->firstWhere('user_id', Auth::id());
    }

    public function index()
    {
        $cart = $this->getCart();
        abort_if(!$cart || $cart->items->isEmpty(), 404);
        $grouped = $cart->items->groupBy(fn($i) => $i->produk->seller->id);
        return view('checkout.index', compact('cart', 'grouped'));
    }

    public function process(Request $request)
    {
        $cart = $this->getCart();
        abort_if(!$cart || $cart->items->isEmpty(), 404);

        $data = $request->validate([
            'metode' => 'required|in:ewallet,rekening',
            'ekspedisi' => 'array',
            'ekspedisi.*' => 'nullable|string',
            'shipping_address' => 'required|string|min:10',
        ]);

        $total = 0;
        foreach ($cart->items as $i) {
            $harga = $i->produk->harga;
            $diskon = $i->produk->diskon_persen;
            $subtotal = (int) round($harga * (100 - $diskon) / 100) * $i->qty;
            $total += $subtotal;
        }

        $order = Order::create([
            'buyer_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending',
            'shipping_address' => $data['shipping_address'],
        ]);

        foreach ($cart->items as $i) {
            $harga = $i->produk->harga;
            $diskon = $i->produk->diskon_persen;
            $subtotal = (int) round($harga * (100 - $diskon) / 100) * $i->qty;
            $item = OrderItem::create([
                'order_id' => $order->id,
                'produk_id' => $i->produk->id,
                'seller_id' => $i->produk->seller->id,
                'harga' => $harga,
                'diskon_persen' => $diskon,
                'qty' => $i->qty,
                'subtotal' => $subtotal,
                'ekspedisi' => $i->produk->is_digital ? 'Digital' : $request->input('ekspedisi.' . $i->produk->seller->id),
                'tracking_status' => 'awaiting_payment',
            ]);
            Shipment::create([
                'order_item_id' => $item->id,
                'ekspedisi' => $item->ekspedisi,
                'status' => 'awaiting_payment',
            ]);

            // kurangi stok produk saat checkout (reservasi)
            $prod = $i->produk;
            if ($prod->stok >= $i->qty) {
                $prod->decrement('stok', $i->qty);
            }
        }

        Payment::create([
            'order_id' => $order->id,
            'metode' => $data['metode'],
            'status' => 'unpaid',
        ]);

        // kosongkan cart
        $cart->items()->delete();

        return redirect()->route('dashboard.buyer');
    }

    public function uploadBukti(Request $request, $orderId)
    {
        try {
            $order = Order::findOrFail($orderId);

            if ($order->buyer_id !== Auth::id()) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses pesanan ini.');
            }

            $request->validate([
                'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            ]);

            $path = $request->file('bukti')->store('bukti', 'public');
            $payment = $order->payment;
            $payment->bukti_path = $path;
            $payment->status = 'waiting_confirmation';
            $payment->save();
            $order->status = 'paid';
            $order->save();

            foreach ($order->items as $item) {
                optional($item->shipment)->update(['status' => 'paid']);
            }

            return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengunggah bukti pembayaran.');
        }
    }

    public function markPaid(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }
        $order->status = 'paid';
        $order->save();
        return back();
    }

    public function markReceived(OrderItem $orderItem)
    {
        if ($orderItem->order->buyer_id !== Auth::id()) {
            abort(403);
        }
        $orderItem->tracking_status = 'delivered';
        $orderItem->save();
        optional($orderItem->shipment)->update(['status' => 'received']);
        return back();
    }

    public function rate(Request $request, OrderItem $orderItem)
    {
        if ($orderItem->order->buyer_id !== Auth::id()) {
            abort(403);
        }
        $data = $request->validate([
            'bintang' => 'required|integer|min:1|max:6',
            'ulasan' => 'nullable|string',
        ]);
        $ratingData = $data;
        if ($request->hasFile('foto')) {
            $ratingData['foto_path'] = $request->file('foto')->store('rating', 'public');
        }
        Rating::updateOrCreate([
            'order_item_id' => $orderItem->id,
        ], $ratingData);
        return back();
    }

    public function submitDigitalInfo(Request $request, OrderItem $orderItem)
    {
        if ($orderItem->order->buyer_id !== Auth::id()) {
            abort(403);
        }
        if (!$orderItem->produk->is_digital) {
            abort(400);
        }
        $data = $request->validate([
            'digital_platform' => 'required|string|max:255',
            'digital_account' => 'required|string|max:255',
        ]);
        $orderItem->fill($data)->save();
        return back();
    }

    public function uploadItemProof(Request $request, $orderItemId)
    {
        try {
            $orderItem = OrderItem::findOrFail($orderItemId);

            if ($orderItem->order->buyer_id !== Auth::id()) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses item pesanan ini.');
            }

            $validated = $request->validate([
                'metode' => 'nullable|string|max:50',
                'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            ]);

            $path = $request->file('bukti')->store('bukti', 'public');

            PaymentProof::create([
                'order_item_id' => $orderItem->id,
                'metode' => $validated['metode'] ?? null,
                'path' => $path,
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'Item pesanan tidak ditemukan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengunggah bukti pembayaran.');
        }
    }
}


