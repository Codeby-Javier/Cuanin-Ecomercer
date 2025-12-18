<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerDashboardController extends Controller
{
    public function index()
    {
        $items = OrderItem::with([
                'order' => function($query) {
                    $query->with(['payment']);
                }, 
                'produk', 
                'shipment', 
                'paymentProofs'
            ])
            ->where('seller_id', Auth::id())
            ->latest()
            ->paginate(20);

        // ringkasan stok dan terjual
        $ownedProducts = \App\Models\Produk::where('user_id', Auth::id())->get(['id','stok']);
        $totalStock = (int) $ownedProducts->sum('stok');
        $soldQty = (int) OrderItem::where('seller_id', Auth::id())->sum('qty');

        return view('dashboard.seller', compact('items','totalStock','soldQty'));
    }

    public function updateTracking(Request $request, $orderItemId)
    {
        try {
            $orderItem = OrderItem::findOrFail($orderItemId);

            if ($orderItem->seller_id !== Auth::id()) {
                abort(403, 'Anda tidak memiliki izin untuk memperbarui pesanan ini.');
            }

            $data = $request->validate([
                'status' => 'required|in:paid,packing,shipping,delivered',
                'ekspedisi' => 'nullable|string',
                'resi' => 'nullable|string',
            ]);

            $orderItem->tracking_status = $data['status'];
            $orderItem->save();

            $shipment = $orderItem->shipment;
            if ($shipment) {
                $shipment->fill([
                    'status' => $data['status'],
                    'ekspedisi' => $data['ekspedisi'] ?? $shipment->ekspedisi,
                    'resi' => $data['resi'] ?? $shipment->resi,
                ])->save();
            }

            return back()->with('success', 'Status pengiriman berhasil diperbarui.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'Item pesanan tidak ditemukan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memperbarui status pengiriman.');
        }
    }
}


