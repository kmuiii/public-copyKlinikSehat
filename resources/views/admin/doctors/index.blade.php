@extends('layouts.app')
@section('title', 'Dokter')
@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-person-badge me-2"></i>Manajemen Dokter</h1>
        <p>Data dokter beserta profil dan spesialisasi</p>
    </div>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i>Tambah Dokter
    </a>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari nama dokter..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="specialization_id" class="form-select">
                    <option value="">Semua Spesialisasi</option>
                    @foreach($specializations as $spec)
                        <option value="{{ $spec->id }}" @selected(request('specialization_id') == $spec->id)>{{ $spec->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-brand">Filter</button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Dokter</th>
                    <th>Spesialisasi</th>
                    <th>No. SIP</th>
                    <th>Tarif</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctors as $doctor)
                <tr>
                    <td>{{ $doctors->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $doctor->photo_url }}" alt="" class="rounded-circle" style="width:36px;height:36px;object-fit:cover">
                            <div>
                                <div class="fw-semibold">{{ $doctor->user->name }}</div>
                                <div class="text-muted small">{{ $doctor->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge" style="background:var(--brand-dark)">{{ $doctor->specialization->name }}</span></td>
                    <td class="text-muted small">{{ $doctor->license_number }}</td>
                    <td>Rp {{ number_format($doctor->consultation_fee, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('admin.doctors.show', $doctor) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.doctors.destroy', $doctor) }}" class="d-inline"
                              onsubmit="return confirm('Hapus dokter ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data dokter</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $doctors->links() }}</div>
</div>
@endsection