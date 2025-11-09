@extends('layouts.app')

@section('content')
<h1>Edit Corndog</h1>

<form action="{{ route('corndogs.update', $corndog) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $corndog->name) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control">{{ old('description', $corndog->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $corndog->price) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $corndog->stock) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Foto</label>
        @if($corndog->image)
            <div class="mb-2">
                <img src="{{ asset('storage/'.$corndog->image) }}" alt="{{ $corndog->name }}" style="height:100px;">
            </div>
        @endif
        <input type="file" name="image" class="form-control">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>
</form>
@endsection
