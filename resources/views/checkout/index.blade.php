@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Checkout</h1>
<form method="post" action="{{ route('checkout.process') }}">@csrf
    <div class="mb-3">
        <label class="form-label">Metode Pembayaran</label>
        <select name="metode" class="form-select" required>
            <option value="ewallet">E-Wallet</option>
            <option value="rekening">Rekening</option>
        </select>
        <div class="form-text">Opsi berdasarkan info penjual pada setiap kelompok di bawah.</div>
    </div>

    @foreach($grouped as $sellerId => $items)
        <div class="card mb-3">
            <div class="card-header">Penjual: {{ $items->first()->produk->seller->name }}</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Ekspedisi</label>
                    @php
                        $exp = $items->first()->produk->seller->seller_expedition;
                        $opts = collect(explode(',', (string) $exp))->map(fn($v)=>trim($v))->filter();
                    @endphp
                    <select class="form-select" name="ekspedisi[{{ $sellerId }}]">
                        @forelse($opts as $op)
                            <option value="{{ $op }}">{{ $op }}</option>
                        @empty
                            <option value="Manual">Manual</option>
                        @endforelse
                    </select>
                    <div class="form-text">
                        @if($items->first()->produk->seller->seller_bank)
                            Rekening: {{ $items->first()->produk->seller->seller_bank }}
                        @endif
                        @if($items->first()->produk->seller->seller_ewallet)
                            | E-Wallet: {{ $items->first()->produk->seller->seller_ewallet }}
                        @endif
                    </div>
                </div>
                <ul class="list-group">
                    @foreach($items as $i)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $i->produk->nama }} x {{ $i->qty }}</span>
                            @php $harga = (int) round($i->produk->harga * (100 - $i->produk->diskon_persen) / 100) * $i->qty; @endphp
                            <span>Rp{{ number_format($harga,0,',','.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-3">
                    <label class="form-label">Tulis Alamat Lengkap Pengiriman</label>
                    <textarea class="form-control" name="shipping_address" rows="3" placeholder="Nama penerima, No HP, Jalan/No, RT/RW, Kel/Desa, Kec, Kota/Kab, Provinsi, Kode Pos" required></textarea>
                </div>
            </div>
        </div>
    @endforeach

    <div class="text-end">
        <button class="btn btn-success">Bayar</button>
    </div>
</form>
@endsection


