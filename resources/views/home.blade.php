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

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Produk Terbaru</h1>
    <form method="get" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk" class="form-control form-control-sm"/>
        <select name="kategori" class="form-select form-select-sm">
            <option value="">Semua Kategori</option>
            @foreach($kategori as $k)
                <option value="{{ $k->slug }}" @selected(request('kategori')===$k->slug)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <select name="sort" class="form-select form-select-sm">
            <option value="terbaru" @selected(request('sort')==='terbaru' || !request('sort'))>Terbaru</option>
            <option value="harga_asc" @selected(request('sort')==='harga_asc')>Harga Termurah</option>
            <option value="harga_desc" @selected(request('sort')==='harga_desc')>Harga Termahal</option>
        </select>
        <input type="number" name="harga_min" value="{{ request('harga_min') }}" placeholder="Harga Min" class="form-control form-control-sm"/>
        <input type="number" name="harga_max" value="{{ request('harga_max') }}" placeholder="Harga Max" class="form-control form-control-sm"/>
        <button class="btn btn-sm btn-primary">Filter</button>
    </form>
    </div>

<div class="row g-3">
@foreach($produk as $p)
    <div class="col-6 col-md-3">
        <div class="card h-100">
            @php $img = $p->images->first(); @endphp
            <a href="{{ route('produk.show',$p->slug) }}">
                <img src="{{ $img ? route('img', ['path' => $img->path]) : asset('favicon.ico') }}" class="card-img-top" alt="{{ $p->nama }}">
            </a>
            <div class="card-body">
                <h2 class="h6"><a class="text-decoration-none" href="{{ route('produk.show',$p->slug) }}">{{ $p->nama }}</a></h2>
                @if($p->diskon_persen>0)
                    <div><span class="text-muted text-decoration-line-through">Rp{{ number_format($p->harga,0,',','.') }}</span>
                    <span class="badge bg-danger">-{{ $p->diskon_persen }}%</span></div>
                @endif
                <div class="fw-bold">Rp{{ number_format($p->harga_setelah_diskon,0,',','.') }}</div>
                <div class="small text-muted mt-1">
                    <i class="bi bi-shop me-1"></i>{{ $p->seller->name }}
                    @if($p->seller->seller_store_address)
                        <span class="ms-2"><i class="bi bi-geo-alt me-1"></i>{{ $p->seller->seller_store_address }}</span>
                    @endif
                    @if($p->seller->seller_expedition)
                        <span class="ms-2"><i class="bi bi-truck me-1"></i>{{ $p->seller->seller_expedition }}</span>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-white">
                <form method="post" action="{{ route('wishlist.store',$p) }}">@csrf
                    <button class="btn btn-sm btn-success w-100">Tambah ke Wishlist</button>
                </form>
            </div>
        </div>
    </div>
@endforeach
</div>

<div class="mt-3">
    {{ $produk->links() }}
</div>
@endsection


