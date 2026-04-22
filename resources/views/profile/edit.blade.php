@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')

<div class="page-header">
    <h1><i class="bi bi-person-circle me-2"></i>Profil Saya</h1>
    <p>Kelola informasi akun dan data pribadi Anda</p>
</div>

<div class="row g-4">
    {{-- ═══ KOLOM KIRI: Avatar & Info Singkat ═══ --}}
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body py-4">
                @if($doctor && $doctor->photo)
                    <img src="{{ asset('storage/' . $doctor->photo) }}" alt="Foto"
                         class="rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover;border:3px solid var(--brand)">
                @else
                    <div class="rounded-circle bg-brand-light mx-auto mb-3 d-flex align-items-center justify-content-center"
                         style="width:96px;height:96px;background:var(--brand-light);border:3px solid var(--brand)">
                        <i class="bi bi-person fs-1" style="color:var(--brand-dark)"></i>
                    </div>
                @endif
                <h5 class="mb-1 fw-bold">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <span class="badge rounded-pill px-3 py-2"
                      style="background:var(--brand-dark);font-size:.8rem">
                    {{ ucfirst($user->role) }}
                </span>
                @if($patient)
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted small">Kode Pasien</div>
                    <div class="fw-bold" style="color:var(--brand-dark)">{{ $patient->patient_code }}</div>
                </div>
                @endif
                @if($doctor)
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted small">Spesialisasi</div>
                    <div class="fw-bold">{{ $doctor->specialization?->name ?? '-' }}</div>
                    <div class="text-muted small mt-1">SIP: {{ $doctor->license_number }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══ KOLOM KANAN: Form ═══ --}}
    <div class="col-md-8">

        {{-- Tab Navigation --}}
        <ul class="nav nav-tabs mb-3" id="profileTab">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-info">
                    <i class="bi bi-person me-1"></i>Info Akun
                </button>
            </li>
            @if($patient)
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-patient">
                    <i class="bi bi-clipboard2-heart me-1"></i>Data Pasien
                </button>
            </li>
            @endif
            @if($doctor)
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-doctor">
                    <i class="bi bi-person-badge me-1"></i>Profil Dokter
                </button>
            </li>
            @endif
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-password">
                    <i class="bi bi-lock me-1"></i>Password
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link text-danger" data-bs-toggle="tab" data-bs-target="#tab-delete">
                    <i class="bi bi-trash me-1"></i>Hapus Akun
                </button>
            </li>
        </ul>

        <div class="tab-content">

            {{-- ── Tab Info Akun ── --}}
            <div class="tab-pane fade show active" id="tab-info">
                <div class="card">
                    <div class="card-header">Informasi Akun</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf @method('PATCH')
                            <input type="hidden" name="_tab" value="info">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if($user->isDirty('email'))
                                <div class="form-text text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Email belum diverifikasi.</div>
                                @endif
                            </div>
                            <button class="btn btn-brand">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ── Tab Data Pasien ── --}}
            @if($patient)
            <div class="tab-pane fade" id="tab-patient">
                <div class="card">
                    <div class="card-header">Data Kesehatan Pasien</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="_tab" value="patient">
                            {{-- Teruskan nama & email agar tidak error validasi --}}
                            <input type="hidden" name="name" value="{{ $user->name }}">
                            <input type="hidden" name="email" value="{{ $user->email }}">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror"
                                           value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}">
                                    @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">Pilih...</option>
                                        <option value="L" @selected(old('gender', $patient->gender) === 'L')>Laki-laki</option>
                                        <option value="P" @selected(old('gender', $patient->gender) === 'P')>Perempuan</option>
                                    </select>
                                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Nomor Telepon</label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $patient->phone) }}" placeholder="08xxxxxxxxxx">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Alamat</label>
                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                                              rows="3">{{ old('address', $patient->address) }}</textarea>
                                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mt-3">
                                <button class="btn btn-brand">
                                    <i class="bi bi-save me-1"></i>Simpan Data Pasien
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            {{-- ── Tab Profil Dokter ── --}}
            @if($doctor)
            <div class="tab-pane fade" id="tab-doctor">
                <div class="card">
                    <div class="card-header">Profil Dokter</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf @method('PATCH')
                            <input type="hidden" name="_tab" value="doctor">
                            <input type="hidden" name="name" value="{{ $user->name }}">
                            <input type="hidden" name="email" value="{{ $user->email }}">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Bio / Deskripsi</label>
                                <textarea name="bio" class="form-control @error('bio') is-invalid @enderror"
                                          rows="4">{{ old('bio', $doctor->bio) }}</textarea>
                                @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Foto Profil</label>
                                @if($doctor->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $doctor->photo) }}" alt=""
                                         class="rounded" style="height:80px;object-fit:cover">
                                    <div class="text-muted small mt-1">Foto saat ini</div>
                                </div>
                                @endif
                                <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror"
                                       accept="image/jpeg,image/png">
                                <div class="form-text">JPG/PNG, max 2MB. Kosongkan jika tidak ingin mengganti.</div>
                                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button class="btn btn-brand">
                                <i class="bi bi-save me-1"></i>Simpan Profil Dokter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            {{-- ── Tab Password ── --}}
            <div class="tab-pane fade" id="tab-password">
                <div class="card">
                    <div class="card-header">Ubah Password</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.password') }}">
                            @csrf @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password Saat Ini *</label>
                                <input type="password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       autocomplete="current-password">
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password Baru * <span class="text-muted small">(min. 8 karakter)</span></label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       autocomplete="new-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Konfirmasi Password Baru *</label>
                                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                            </div>
                            <button class="btn btn-brand">
                                <i class="bi bi-lock me-1"></i>Ubah Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ── Tab Hapus Akun ── --}}
            <div class="tab-pane fade" id="tab-delete">
                <div class="card border-danger">
                    <div class="card-header text-danger bg-danger bg-opacity-10">
                        <i class="bi bi-exclamation-triangle me-2"></i>Zona Berbahaya
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Setelah akun dihapus, semua data akan terhapus permanen dan tidak bisa dipulihkan.</p>
                        <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                            <i class="bi bi-trash me-1"></i>Hapus Akun Saya
                        </button>
                    </div>
                </div>
            </div>

        </div>{{-- end tab-content --}}
    </div>
</div>

{{-- Modal Konfirmasi Hapus Akun --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-trash me-2"></i>Konfirmasi Hapus Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf @method('DELETE')
                <div class="modal-body">
                    <p>Masukkan password Anda untuk mengkonfirmasi penghapusan akun.</p>
                    <input type="password" name="password"
                           class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                           placeholder="Password Anda">
                    @error('password', 'userDeletion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Auto-open tab sesuai flash atau error --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pertahankan tab aktif setelah submit
    const urlParams = new URLSearchParams(window.location.search);
    @if(session('success') && request()->is('profile'))
        // 
    @endif

    // Buka tab delete jika ada error di sana
    @error('password', 'userDeletion')
        const deleteTab = document.querySelector('[data-bs-target="#tab-delete"]');
        if (deleteTab) new bootstrap.Tab(deleteTab).show();
        const modal = new bootstrap.Modal(document.getElementById('deleteAccountModal'));
        modal.show();
    @enderror
});
</script>
@endpush
@endsection