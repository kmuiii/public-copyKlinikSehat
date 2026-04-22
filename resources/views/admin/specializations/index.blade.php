@extends('layouts.app')
@section('title', 'Spesialisasi')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-tags me-2"></i>Spesialisasi</h1>
        <p>Kelola spesialisasi dokter</p>
    </div>
    <a href="{{ route('admin.specializations.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i>Tambah
    </a>
</div>

{{-- Search --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama spesialisasi..." value="{{ request('search') }}">
            <button class="btn btn-brand">Cari</button>
            @if(request('search'))<a href="{{ route('admin.specializations.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Nama Spesialisasi</th>
                    <th>Jumlah Dokter</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specializations as $spec)
                <tr>
                    <td>{{ $specializations->firstItem() + $loop->index }}</td>
                    <td class="fw-semibold">{{ $spec->name }}</td>
                    <td>
                        <span class="badge" style="background:var(--brand-dark)">{{ $spec->doctors_count ?? $spec->doctors->count() }}</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.specializations.edit', $spec) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.specializations.destroy', $spec) }}" class="d-inline"
                              onsubmit="return confirm('Hapus spesialisasi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $specializations->links() }}
    </div>
</div>
@endsection