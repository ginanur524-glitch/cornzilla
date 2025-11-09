@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Corndog</h1>
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">Kembali ke Dashboard</a>
        <a href="{{ route('corndogs.create') }}" class="btn btn-success">Tambah Corndog</a>
    </div>
</div>

@if($corndogs->isEmpty())
    <div class="alert alert-info">Belum ada corndog yang ditambahkan.</div>
@else
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($corndogs as $c)
                <tr>
                    <td>{{ $loop->iteration + ($corndogs->currentPage()-1) * $corndogs->perPage() }}</td>
                    <td>
                        @if($c->image && file_exists(public_path('storage/'.$c->image)))
                            <img src="{{ asset('storage/'.$c->image) }}" alt="{{ $c->name }}" style="height:60px; object-fit:cover;">
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif
                    </td>
                    <td>{{ $c->name }}</td>
                    <td>Rp {{ number_format($c->price,0,',','.') }}</td>
                    <td>{{ $c->stock }}</td>
                    <td class="d-flex gap-1">
                        <a class="btn btn-sm btn-primary" href="{{ route('corndogs.show', $c) }}">Lihat</a>
                        <a class="btn btn-sm btn-warning" href="{{ route('corndogs.edit', $c) }}">Edit</a>
                        <form action="{{ route('corndogs.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus corndog ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $corndogs->links() }}</div>
@endif
@endsection
