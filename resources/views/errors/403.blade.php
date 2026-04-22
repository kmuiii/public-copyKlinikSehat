@extends('layouts.app')
@section('title', '403 - Akses Ditolak')
@section('content')
<div class="text-center py-5">
    <h1 class="fw-bold" style="font-size:4rem;color:var(--brand-dark)">403</h1>
    <h4 class="mb-2">Akses Tidak Diizinkan</h4>
    <p class="text-muted mb-4">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-dark px-4">
        <i class="bi bi-house me-2"></i>Kembali ke Dashboard
    </a>
</div>
@endsection