@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Kategori: {{ $kategori->nama }}</h1>
<div class="row g-3">
@foreach($produk as $p)
    <div class="col-6 col-md-3">
        <div class="card h-100">
            @php $img = $p->images->first(); @endphp
            <img src="{{ $img ? route('img', ['path' => $img->path]) : asset('favicon.ico') }}" class="card-img-top" alt="{{ $p->nama }}">
            <div class="card-body">
                <h2 class="h6"><a class="text-decoration-none" href="{{ route('produk.show',$p->slug) }}">{{ $p->nama }}</a></h2>
                <div class="d-flex align-items-center gap-2">
                    @if($p->is_digital)
                        <span class="badge bg-info">Digital</span>
                    @endif
                    <span class="fw-bold">Rp{{ number_format($p->harga_setelah_diskon,0,',','.') }}</span>
                </div>
            </div>
        </div>
    </div>
@endforeach
</div>

<div class="mt-3">{{ $produk->links() }}</div>
@endsection


