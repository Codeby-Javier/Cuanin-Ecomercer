@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Wishlist</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($grouped->isEmpty())
    <div class="alert alert-info">
        Wishlist Anda masih kosong. <a href="{{ route('home') }}" class="alert-link">Jelajahi produk</a> dan tambahkan ke wishlist!
    </div>
@else
@php $grandTotal = 0; @endphp
@foreach($grouped as $sellerId => $items)
    <div class="card mb-3">
        <div class="card-header">Penjual: {{ $items->first()->produk->seller->name }}</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                <tbody>
                @php $total = 0; @endphp
                @foreach($items as $i)
                    @php
                        $harga = (int) round($i->produk->harga * (100 - $i->produk->diskon_persen) / 100);
                        $sub = $harga * $i->qty; $total += $sub; $grandTotal += $sub;
                    @endphp
                    <tr>
                        <td>{{ $i->produk->nama }}</td>
                        <td class="text-end">Rp{{ number_format($harga,0,',','.') }}</td>
                        <td class="text-center">{{ $i->qty }}</td>
                        <td class="text-end">Rp{{ number_format($sub,0,',','.') }}</td>
                        <td class="text-end">
                            <form method="post" action="{{ route('wishlist.destroy',$i) }}" onsubmit="return confirm('Hapus item dari wishlist?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot><tr><th colspan="3">Total Penjual</th><th class="text-end">Rp{{ number_format($total,0,',','.') }}</th><th></th></tr></tfoot>
            </table>
        </div>
    </div>
@endforeach

<div class="card">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div class="fw-bold">Grand Total: Rp{{ number_format($grandTotal,0,',','.') }}</div>
        <a href="{{ route('checkout.index') }}" class="btn btn-primary">Checkout / Bayar</a>
    </div>
</div>
@endif
@endsection


