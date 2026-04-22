@extends('layouts.app')
@section('title', '404 - Halaman Tidak Ditemukan')
@section('content')
<div class="text-center py-5">
    <h1 class="fw-bold" style="font-size:4rem;color:var(--brand-dark)">404</h1>
    <h4 class="mb-2">Halaman Tidak Ditemukan</h4>
    <p class="text-muted mb-4">Halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-dark px-4">
        <i class="bi bi-house me-2"></i>Kembali ke Dashboard
    </a>
</div>
@endsection