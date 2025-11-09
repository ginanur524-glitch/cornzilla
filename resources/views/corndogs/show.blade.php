@extends('layouts.app')

@section('content')
<a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>

<h1>{{ $corndog->name }}</h1>
<p>{{ $corndog->description }}</p>
<p>Harga: Rp {{ number_format($corndog->price,0,',','.') }}</p>
<p>Stok: {{ $corndog->stock }}</p>

@if($corndog->image && file_exists(public_path('storage/'.$corndog->image)))
    <img src="{{ asset('storage/'.$corndog->image) }}" alt="{{ $corndog->name }}" style="height:150px; object-fit:cover;">
@else
    <span class="text-muted">Tidak ada foto</span>
@endif
@endsection
