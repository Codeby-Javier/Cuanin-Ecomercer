@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Dashboard Pembeli</h1>

@foreach($orders as $order)
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <div>Order #{{ $order->id }} | Status: {{ $order->status }}</div>
        <div>Total: <strong>Rp{{ number_format($order->total,0,',','.') }}</strong></div>
    </div>
    <div class="card-body">
        @if($order->payment && $order->payment->status !== 'confirmed')
        <form class="row g-2 align-items-center" method="post" enctype="multipart/form-data" action="{{ route('checkout.uploadBukti',$order) }}">@csrf
            <div class="col-auto"><input type="file" name="bukti" class="form-control" required></div>
            <div class="col-auto"><button class="btn btn-primary">Upload Bukti Bayar</button></div>
        </form>
        @endif

        <div class="table-responsive mt-3">
            <table class="table">
                <thead><tr><th>Produk</th><th>Penjual</th><th>Status Pengiriman saat ini</th><th>Akun untuk Pengiriman Produk Digital</th><th>Metode Pembayaran yang digunakan</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->produk->nama }}</td>
                        <td>
                            <div>{{ $item->seller->name }}</div>
                            @if($item->seller->seller_bank)
                                <div class="small text-muted"><i class="bi bi-bank me-1"></i>{{ $item->seller->seller_bank }}</div>
                            @endif
                            @if($item->seller->seller_ewallet)
                                <div class="small text-muted"><i class="bi bi-wallet2 me-1"></i>{{ $item->seller->seller_ewallet }}</div>
                            @endif
                        </td>
                        <td>
                            @php
                                $status = optional($item->shipment)->status ?? $item->tracking_status;
                                $map = [
                                    'awaiting_payment' => 'Menunggu Pembayaran',
                                    'paid' => 'Pembayaran telah diterima',
                                    'packing' => 'Produk sedang dikemas',
                                    'shipping' => 'Produk dalam proses pengiriman',
                                    'delivered' => 'Produk sudah diterima oleh pembeli',
                                    'received' => 'Produk sudah diterima oleh pembeli',
                                ];
                            @endphp
                            {{ $map[$status] ?? $status }}
                        </td>
                        <td>
                            @if($item->produk->is_digital)
                                <form method="post" action="{{ route('order.digitalInfo',$item) }}" class="row g-2 align-items-center">@csrf
                                    <div class="col-12 col-md-5"><input type="text" name="digital_platform" class="form-control form-control-sm" placeholder="Platform (Email/WA/Drive, dll)" value="{{ $item->digital_platform }}" required></div>
                                    <div class="col-12 col-md-7"><input type="text" name="digital_account" class="form-control form-control-sm" placeholder="Akun/Link Tujuan" value="{{ $item->digital_account }}" required></div>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="d-flex flex-column gap-2">
                            @if(!$item->paymentProofs || !$item->paymentProofs->count())
                                <form class="d-flex gap-2 align-items-center" method="post" enctype="multipart/form-data" action="{{ route('order.uploadItemProof', $item->id) }}">@csrf
                                    <input type="text" name="metode" placeholder="Metode (Rekening/E-Wallet)" class="form-control form-control-sm" />
                                    <input type="file" name="bukti" class="form-control form-control-sm" required />
                                    <button class="btn btn-sm btn-primary">Upload Bukti ke Penjual</button>
                                </form>
                            @endif
                            @if($item->paymentProofs && $item->paymentProofs->count())
                                <div class="small">Bukti terkirim: @foreach($item->paymentProofs as $p) <a href="{{ asset('storage/'.$p->path) }}" target="_blank" class="me-2">File</a> @endforeach</div>
                            @endif
                            @if(($item->shipment && $item->shipment->status !== 'received') || (!$item->shipment && $item->tracking_status !== 'delivered'))
                                <form method="post" action="{{ route('order.received',$item) }}">@csrf
                                    <button class="btn btn-sm btn-success">Produk telah diterima</button>
                                </form>
                            @endif
                            @if(optional($item->shipment)->status === 'received')
                                <form method="post" action="{{ route('order.rate',$item) }}" class="row g-2" enctype="multipart/form-data">@csrf
                                    <div class="col-auto">
                                        <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
                                    </div>
                                    <div class="col-auto">
                                        <select name="bintang" class="form-select form-select-sm" required>
                                            @for($i=1;$i<=6;$i++)
                                            <option value="{{ $i }}">{{ $i }} ⭐</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col"><input type="text" name="ulasan" class="form-control form-control-sm" placeholder="Ulasan (opsional)"></div>
                                    <div class="col-auto"><button class="btn btn-sm btn-outline-primary">Kirim Rating</button></div>
                                </form>
                            @endif
                            @php
                                $methodLabel = optional($order->payment)->metode === 'rekening' ? 'Rekening' : 'E-Wallet';
                                $accountInfo = optional($item->seller)->{ $methodLabel === 'Rekening' ? 'seller_bank' : 'seller_ewallet' };
                            @endphp
                            <div class="mt-2"><strong>Metode Pembayaran dipilih:</strong> {{ $methodLabel }} @if($accountInfo) - {{ $accountInfo }} @endif</div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach

{{ $orders->links() }}
@endsection


