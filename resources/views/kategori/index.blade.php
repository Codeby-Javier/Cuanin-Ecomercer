@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Kategori</h1>
<div class="row g-3">
@foreach($kategori as $k)
    <div class="col-6 col-md-3">
        <a class="card text-decoration-none" href="{{ route('kategori.show',$k->slug) }}">
            <div class="card-body text-center fw-semibold">
                @php $isIcon = $k->icon && str_starts_with($k->icon, 'bi-'); @endphp
                <div class="display-6">
                    @if($isIcon)
                        <i class="bi {{ $k->icon }}"></i>
                    @elseif($k->icon)
                        <img src="{{ asset('storage/'.$k->icon) }}" alt="{{ $k->nama }}" style="height:48px;width:auto;">
                    @else
                        <i class="bi bi-grid"></i>
                    @endif
                </div>
                <div class="mt-2">{{ $k->nama }}</div>
            </div>
        </a>
    </div>
@endforeach
</div>
@endsection


