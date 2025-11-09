@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-center fw-bold" style="font-family: 'Poppins', sans-serif;">Dashboard CornZilla</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary h-100 shadow">
            <div class="card-body text-center">
                <h5 class="card-title">Total Corndog</h5>
                <h2 class="card-text display-5">{{ $totalCorndogs }}</h2>
                <a href="{{ route('corndogs.index') }}" class="btn btn-light btn-sm mt-3">Lihat Semua Corndog</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success h-100 shadow">
            <div class="card-body text-center">
                <h5 class="card-title">Total Stok</h5>
                <h2 class="card-text display-5">{{ $totalStock }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-warning h-100 shadow">
            <div class="card-body text-center">
                <h5 class="card-title">Tambah Corndog Baru</h5>
                <p class="card-text">Tambahkan corndog baru ke toko dengan cepat.</p>
                <a href="{{ route('corndogs.create') }}" class="btn btn-light btn-sm">Tambah Sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection
