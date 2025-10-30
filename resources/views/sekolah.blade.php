<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .badge-active { background-color: #28a745; color: white; }
        .badge-inactive { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Daftar Sekolah</h2>
    
    {{-- 📢 Notifikasi Sukses/Error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="toolbar mb-3 d-flex justify-content-between">
        {{-- Tombol Tambah --}}
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahSekolahModal">
            <i class="fas fa-plus"></i> Tambah Sekolah
        </button>

        {{-- Tombol Hapus Terpilih --}}
        <form action="{{ route('sekolah.deleteSelected') }}" method="POST" id="delete-selected-form" class="d-inline">
            @csrf
            @method('DELETE') 
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus item yang terpilih?')">
                <i class="fas fa-trash"></i> Hapus Terpilih
            </button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width: 5%;"><input type="checkbox" id="checkAll"></th>
                    <th style="width: 25%;">Nama Sekolah</th>
                    <th style="width: 15%;">Status</th>
                    <th>Team yang Melayani</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop melalui data $sekolahs yang dikirim dari Controller --}}
                @forelse($sekolahs as $sekolah)
                    <tr>
                        <td>
                            <input type="checkbox" name="check[]" value="{{ $sekolah->id }}" form="delete-selected-form" class="row-check">
                        </td>
                        <td>{{ $sekolah->nama_sekolah }}</td>
                        <td>
                            {{-- Tampilkan status aktif/non-aktif --}}
                            @if ($sekolah->is_active)
                                <span class="badge badge-active">Aktif</span>
                            @else
                                <span class="badge badge-inactive">Non-Aktif</span>
                            @endif
                        </td>
                        <td>
                            {{-- Menampilkan Team Masak yang Melayani --}}
                            @forelse($sekolah->teamMasaks as $team)
                                <span class="badge bg-info text-dark me-1">{{ $team->nama_team }}</span>
                            @empty
                                <span class="text-muted">Belum ada team</span>
                            @endforelse
                        </td>
                        <td>
                            {{-- Tombol Edit --}}
                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal-{{ $sekolah->id }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            
                            {{-- Tombol Delete Satuan --}}
                            <form action="{{ route('sekolah.destroy', $sekolah->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus {{ $sekolah->nama_sekolah }}?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data Sekolah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- =========================================== --}}
{{--             MODAL TAMBAH (CREATE)           --}}
{{-- =========================================== --}}
<div class="modal fade" id="tambahSekolahModal" tabindex="-1" aria-labelledby="tambahSekolahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('sekolah.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahSekolahModalLabel">Tambah Sekolah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Input Nama Sekolah --}}
                    <div class="mb-3">
                        <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
                        <input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah') }}" required>
                        @error('nama_sekolah') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    {{-- Input Status Aktif --}}
                    <div class="mb-3">
                        <label for="is_active" class="form-label">Status Aktivasi</label>
                        <select name="is_active" id="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                        @error('is_active') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    {{-- Input Relasi Many-to-Many (Team Masak) --}}
                    <div class="mb-3">
                        <label for="team_masak_ids" class="form-label">Team Masak yang Melayani</label>
                        <select name="team_masak_ids[]" id="team_masak_ids" class="form-select" multiple>
                            {{-- Menggunakan $teamMasaks yang dikirim dari controller --}}
                            @foreach($teamMasaks as $teamMasak)
                                <option value="{{ $teamMasak->id }}" {{ in_array($teamMasak->id, old('team_masak_ids', [])) ? 'selected' : '' }}>
                                    {{ $teamMasak->nama_team }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</small>
                        @error('team_masak_ids') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Sekolah</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================================== --}}
{{--             MODAL EDIT (UPDATE)             --}}
{{-- =========================================== --}}
@foreach($sekolahs as $sekolah)
    @php
        // Dapatkan ID team yang terhubung (untuk pre-select)
        $connected_team_ids = $sekolah->teamMasaks->pluck('id')->toArray(); 
    @endphp
    <div class="modal fade" id="editModal-{{ $sekolah->id }}" tabindex="-1" aria-labelledby="editModalLabel-{{ $sekolah->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('sekolah.update', $sekolah->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel-{{ $sekolah->id }}">Edit Sekolah: {{ $sekolah->nama_sekolah }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Input Nama Sekolah --}}
                        <div class="mb-3">
                            <label for="edit_nama_sekolah-{{ $sekolah->id }}" class="form-label">Nama Sekolah</label>
                            <input type="text" class="form-control" id="edit_nama_sekolah-{{ $sekolah->id }}" name="nama_sekolah" value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" required>
                        </div>

                        {{-- Input Status Aktif --}}
                        <div class="mb-3">
                            <label for="edit_is_active-{{ $sekolah->id }}" class="form-label">Status Aktivasi</label>
                            <select name="is_active" id="edit_is_active-{{ $sekolah->id }}" class="form-select" required>
                                <option value="1" {{ old('is_active', $sekolah->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active', $sekolah->is_active) == '0' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                        </div>

                        {{-- Input Relasi Many-to-Many (Team Masak) --}}
                        <div class="mb-3">
                            <label for="edit_team_masak_ids-{{ $sekolah->id }}" class="form-label">Team Masak yang Melayani</label>
                            <select name="team_masak_ids[]" id="edit_team_masak_ids-{{ $sekolah->id }}" class="form-select" multiple>
                                @foreach($teamMasaks as $teamMasak)
                                    <option value="{{ $teamMasak->id }}" 
                                        {{ in_array($teamMasak->id, old('team_masak_ids', $connected_team_ids)) ? 'selected' : '' }}>
                                        {{ $teamMasak->nama_team }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success">Perbarui Sekolah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    // Logika check/uncheck semua checkbox
    document.getElementById('checkAll').onclick = function() {
        var checkboxes = document.querySelectorAll('.row-check');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = this.checked;
        }
    }
</script>

</body>
</html>
