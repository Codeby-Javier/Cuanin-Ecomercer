@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Dashboard Penjual</h1>
    <div class="d-flex gap-2">
        <a href="{{ url('/admin/produks/create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Tambah Produk</a>
        <a href="{{ url('/admin/produks') }}" class="btn btn-outline-secondary"><i class="bi bi-box-seam me-2"></i>Kelola Produk</a>
    </div>
    </div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card"><div class="card-body"><div class="text-muted">Total Stok</div><div class="display-6">{{ $totalStock }}</div></div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-body"><div class="text-muted">Produk Terjual</div><div class="display-6">{{ $soldQty }}</div></div></div>
    </div>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Produk</th>
                <th>Pembayaran</th>
                <th>Ekspedisi</th>
                <th>Alamat Pengiriman</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $it)
            <tr>
                <td>#{{ $it->order->id }}</td>
                <td>{{ $it->produk->nama }} (x{{ $it->qty }})</td>
                <td>
                    <div class="d-flex flex-column gap-1">
                        @if(optional($it->order->payment)->metode)
                            <div class="small text-muted">Metode: {{ ucfirst($it->order->payment->metode) }}</div>
                        @endif
                        @if(optional($it->order->payment)->bukti_path)
                            <div>
                                <span class="badge bg-primary">Order</span>
                                <a href="{{ asset('storage/'.$it->order->payment->bukti_path) }}" target="_blank">Lihat Bukti</a>
                            </div>
                        @endif
                        @if($it->paymentProofs && $it->paymentProofs->count())
                            <div>
                                <span class="badge bg-secondary">Item</span>
                                @foreach($it->paymentProofs as $p) 
                                    <a href="{{ asset('storage/'.$p->path) }}" target="_blank" class="me-2">File {{ $loop->iteration }}</a>
                                    @if($p->metode)
                                        <small class="text-muted">({{ $p->metode }})</small>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                        @if(!optional($it->order->payment)->bukti_path && (!$it->paymentProofs || !$it->paymentProofs->count()))
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </td>
                <td>{{ optional($it->shipment)->ekspedisi }} {{ optional($it->shipment)->resi ? '(' . $it->shipment->resi . ')' : '' }}</td>
                <td>{!! nl2br(e($it->order->shipping_address ?? '')) !!}</td>
                <td>
                    @php
                        $status = optional($it->shipment)->status ?? $it->tracking_status;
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
                    <form method="post" action="{{ route('seller.updateTracking', $it->id) }}" class="row g-2">@csrf
                        <div class="col-auto">
                            <select name="status" class="form-select form-select-sm">
                                <option value="paid">Pembayaran telah diterima</option>
                                <option value="packing">Produk sedang dikemas</option>
                                <option value="shipping">Produk dalam proses pengiriman</option>
                                <option value="delivered">Produk sudah diterima oleh pembeli</option>
                            </select>
                        </div>
                        <div class="col-auto"><input type="text" name="ekspedisi" class="form-control form-control-sm" placeholder="Ekspedisi"></div>
                        <div class="col-auto"><input type="text" name="resi" class="form-control form-control-sm" placeholder="No. Resi"></div>
                        <div class="col-auto"><button class="btn btn-sm btn-primary">Update</button></div>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $items->links() }}
@endsection


