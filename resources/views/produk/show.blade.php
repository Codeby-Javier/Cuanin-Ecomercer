@extends('layouts.app')

@section('content')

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

<div class="row g-4">
    <div class="col-md-6">
        @if($produk->images->isNotEmpty())
        <div id="carouselProduk" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($produk->images as $idx => $img)
                <div class="carousel-item {{ $idx===0 ? 'active':'' }}">
                    <img src="{{ route('img', ['path' => $img->path]) }}" class="d-block w-100" alt="{{ $produk->nama }}">
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduk" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselProduk" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        @endif
    </div>
    <div class="col-md-6">
        <h1 class="h3">{{ $produk->nama }}</h1>
        <div class="mb-2 text-muted">Kategori: <a href="{{ route('kategori.show',$produk->kategori->slug) }}">{{ $produk->kategori->nama }}</a></div>
        @if($produk->diskon_persen>0)
            <div><span class="text-muted text-decoration-line-through">Rp{{ number_format($produk->harga,0,',','.') }}</span>
            <span class="badge bg-danger">-{{ $produk->diskon_persen }}%</span></div>
        @endif
        <div class="display-6 fw-bold">Rp{{ number_format($produk->harga_setelah_diskon,0,',','.') }}</div>
        <div class="mt-3">Stok: {{ $produk->stok }}</div>
        <form method="post" action="{{ route('wishlist.store',$produk) }}" class="mt-3">@csrf
            <button class="btn btn-success">Tambah ke Wishlist</button>
        </form>
        <div class="mt-4">Penjual: {{ $produk->seller->name }}</div>
        @if($produk->seller->seller_store_address)
            <div class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $produk->seller->seller_store_address }}</div>
        @endif
        @if($produk->seller->seller_expedition)
            <div class="text-muted"><i class="bi bi-truck me-1"></i>Ekspedisi tersedia: {{ $produk->seller->seller_expedition }}</div>
        @endif
        <div class="text-muted mt-1">
            @if($produk->seller->seller_bank)
                <div><i class="bi bi-bank me-1"></i>Rekening: {{ $produk->seller->seller_bank }}</div>
            @endif
            @if($produk->seller->seller_ewallet)
                <div><i class="bi bi-wallet2 me-1"></i>E-Wallet: {{ $produk->seller->seller_ewallet }}</div>
            @endif
        </div>
        <p class="mt-3">{!! nl2br(e($produk->deskripsi)) !!}</p>
    </div>
</div>
@endsection


