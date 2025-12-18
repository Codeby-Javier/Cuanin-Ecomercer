@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Profil</h1>
@if(session('status'))
<div class="alert alert-success">{{ session('status') }}</div>
@endif
<form method="post" action="{{ route('profile.update') }}" class="row g-3">@csrf
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-lines-fill me-2"></i>Biodata</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name',$user->full_name) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address',$user->address) }}</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-shop me-2"></i>Pengaturan Penjual</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Ekspedisi yang digunakan</label>
                    <input type="text" name="seller_expedition" class="form-control" value="{{ old('seller_expedition',$user->seller_expedition) }}" placeholder="Misal: JNE, J&T, SiCepat">
                </div>
                <div class="mb-3">
                    <label class="form-label">Rekening</label>
                    <input type="text" name="seller_bank" class="form-control" value="{{ old('seller_bank',$user->seller_bank) }}" placeholder="Bank - No Rek - Atas Nama">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Toko</label>
                    <input type="text" name="seller_store_address" class="form-control" value="{{ old('seller_store_address',$user->seller_store_address) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">E-Wallet</label>
                    <input type="text" name="seller_ewallet" class="form-control" value="{{ old('seller_ewallet',$user->seller_ewallet) }}" placeholder="OVO/DANA/Gopay - No - Nama">
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('dashboard.buyer') }}" class="btn btn-outline-primary"><i class="bi bi-speedometer2 me-2"></i>Dashboard Pembeli</a>
            <a href="{{ route('dashboard.seller') }}" class="btn btn-outline-success"><i class="bi bi-speedometer me-2"></i>Dashboard Penjual</a>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan Profil</button>
    </div>
</form>
@endsection


