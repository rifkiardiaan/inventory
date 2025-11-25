@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="fw-bold mb-3">⚙️ Pengaturan Aplikasi</h4>
            <hr>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="fw-bold">Nama Aplikasi</label>
                    <p class="form-control bg-light">{{ $settings['store_name'] }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Pemilik</label>
                    <p class="form-control bg-light">{{ $settings['owner'] }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="fw-bold">Versi</label>
                    <p class="form-control bg-light">{{ $settings['version'] }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Alamat</label>
                    <p class="form-control bg-light">{{ $settings['address'] ?? 'Belum diatur' }}</p>
                </div>
            </div>

            <hr>
            <a href="#" class="btn btn-primary"><i class="bi bi-pencil-square"></i> Edit Pengaturan</a>
        </div>
    </div>
</div>
@endsection
