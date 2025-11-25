@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Produk</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Produk
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th> {{-- nomor urut berurutan --}}
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>SKU</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                <tr>
                    {{-- Nomor urut otomatis --}}
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $product->name }}</td>

                    {{-- Deskripsi dipotong 40 karakter --}}
                    <td>{{ Str::limit($product->description, 40) }}</td>

                    <td>{{ $product->sku }}</td>

                    <td>
                        @if($product->stock > 20)
                            <span class="badge bg-success badge-stock">{{ $product->stock }} (Tersedia)</span>
                        @elseif($product->stock > 5)
                            <span class="badge bg-warning text-dark badge-stock">{{ $product->stock }} (Stok Rendah)</span>
                        @else
                            <span class="badge bg-danger badge-stock">{{ $product->stock }} (Hampir Habis)</span>
                        @endif
                    </td>

                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" 
                           class="btn btn-sm btn-info btn-action text-white">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}" 
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger btn-action">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection