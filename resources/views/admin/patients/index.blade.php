@extends('layouts.app')
@section('title', 'Daftar Pasien')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-people me-2"></i>Daftar Pasien</h1>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama/email..." value="{{ request('search') }}">
            <button class="btn btn-brand">Cari</button>
            @if(request('search'))<a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                <tr>
                    <td><span class="badge" style="background:var(--brand-dark)">{{ $patient->patient_code }}</span></td>
                    <td class="fw-semibold">{{ $patient->user->name }}</td>
                    <td>{{ $patient->user->email }}</td>
                    <td>{{ $patient->phone ?? '-' }}</td>
                    <td>{{ $patient->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.patients.show', $patient) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pasien</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $patients->links() }}</div>
</div>
@endsection