@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 fw-bold" style="font-family: 'Poppins', sans-serif;">Tambahkan Produk Corndog Baru</h1>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-4">← Kembali ke Dashboard</a>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('corndogs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Corndog</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama corndog" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" placeholder="Masukkan harga" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" placeholder="Masukkan stok" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Corndog</label>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Format gambar: jpg, png. Maksimal 2MB.</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
