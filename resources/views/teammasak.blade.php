<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Team Masak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Daftar Team Masak</h2>
    
    {{-- 📢 Notifikasi Sukses/Error --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="toolbar mb-3 d-flex justify-content-between">
        {{-- Tombol Tambah --}}
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="fas fa-plus"></i> Tambah Team
        </button>

        {{-- Tombol Hapus Terpilih --}}
        <form action="{{ route('team.masak.deleteSelected') }}" method="POST" id="delete-selected-form" class="d-inline">
            @csrf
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
                    <th>Nama Team</th>
                    <th>Sekolah yang Dilayani</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Pastikan variabel $team_masak dan $sekolahs tersedia dari Controller --}}
                @foreach($team_masak as $team)
                    <tr>
                        <td>
                            {{-- Checkbox untuk Hapus Terpilih --}}
                            <input type="checkbox" name="check[]" value="{{ $team->id }}" form="delete-selected-form">
                        </td>
                        <td>{{ $team->nama_team }}</td>
                        <td>
                            {{-- Menampilkan Sekolah yang Dilayani --}}
                            @forelse($team->sekolahs as $sekolah)
                                <span class="badge bg-info text-dark me-1">{{ $sekolah->nama_sekolah }}</span>
                            @empty
                                <span class="text-muted">Tidak ada</span>
                            @endforelse
                        </td>
                        <td>
                            {{-- Tombol Edit --}}
                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal-{{ $team->id }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            
                            {{-- Tombol Delete Satuan --}}
                            <form action="{{ route('team.masak.destroy', $team->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus {{ $team->nama_team }}?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- =========================================== --}}
{{--             MODAL TAMBAH (CREATE)             --}}
{{-- =========================================== --}}
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('team.masak.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahModalLabel">Tambah Team Masak Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Input Nama Team --}}
                    <div class="mb-3">
                        <label for="nama_team" class="form-label">Nama Team</label>
                        <input type="text" class="form-control" id="nama_team" name="nama_team" value="{{ old('nama_team') }}" required>
                        {{-- Catatan: Agar error validation terlihat di modal, Anda mungkin perlu JS untuk membukanya kembali --}}
                        @error('nama_team') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    {{-- Input Relasi Many-to-Many (Sekolah) --}}
                    <div class="mb-3">
                        <label for="sekolah_ids" class="form-label">Sekolah yang Dilayani</label>
                        <select name="sekolah_ids[]" id="sekolah_ids" class="form-select" multiple>
                            {{-- Menggunakan $sekolahs yang dikirim dari controller --}}
                            @foreach($sekolahs ?? [] as $sekolah)
                                <option value="{{ $sekolah->id }}" {{ in_array($sekolah->id, old('sekolah_ids', [])) ? 'selected' : '' }}>
                                    {{ $sekolah->nama_sekolah }}
                                </option>
                            @endforeach
                        </select>
                        @error('sekolah_ids') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Team</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================================== --}}
{{--              MODAL EDIT (UPDATE)              --}}
{{-- =========================================== --}}
@foreach($team_masak as $team)
    @php
        // Dapatkan ID sekolah yang terhubung (untuk pre-select)
        $connected_sekolah_ids = $team->sekolahs->pluck('id')->toArray(); 
    @endphp
    <div class="modal fade" id="editModal-{{ $team->id }}" tabindex="-1" aria-labelledby="editModalLabel-{{ $team->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('team.masak.update', $team->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel-{{ $team->id }}">Edit Team: {{ $team->nama_team }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Input Nama Team --}}
                        <div class="mb-3">
                            <label for="nama_team-{{ $team->id }}" class="form-label">Nama Team</label>
                            <input type="text" class="form-control" id="nama_team-{{ $team->id }}" name="nama_team" value="{{ old('nama_team', $team->nama_team) }}" required>
                        </div>

                        {{-- Input Relasi Many-to-Many (Sekolah) --}}
                        <div class="mb-3">
                            <label for="sekolah_ids-{{ $team->id }}" class="form-label">Sekolah yang Dilayani</label>
                            <select name="sekolah_ids[]" id="sekolah_ids-{{ $team->id }}" class="form-select" multiple>
                                @foreach($sekolahs ?? [] as $sekolah)
                                    <option value="{{ $sekolah->id }}" 
                                        {{ in_array($sekolah->id, old('sekolah_ids', $connected_sekolah_ids)) ? 'selected' : '' }}>
                                        {{ $sekolah->nama_sekolah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success">Perbarui Team</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    // Logika check/uncheck semua checkbox
    document.getElementById('checkAll').onclick = function() {
        var checkboxes = document.querySelectorAll('input[name="check[]"]');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = this.checked;
        }
    }
</script>

</body>
</html>