<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class BuyerDashboardController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.produk.images', 'payment', 'items.shipment')
            ->where('buyer_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('dashboard.buyer', compact('orders'));
    }
}


