<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu Harian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEfAH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-primary">Daftar Menu Harian</h2>
    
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
    {{-- Notifikasi Error Validasi Global (Jika ada) --}}
    @if ($errors->any())
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Gagal Menambah/Mengubah!</strong> Mohon cek kembali input Anda.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    {{-- PERBAIKAN: Form Hapus Terpilih HANYA membungkus toolbar dan tabel agar checkbox terkirim. --}}
    {{-- Kita akan menggunakan JS untuk menghandle Single Delete agar tidak ada Nested Form. --}}
    <form action="{{ route('menu.deleteSelected') }}" method="POST" id="delete-selected-form">
        @csrf
        @method('DELETE') 

        <div class="toolbar mb-3 d-flex justify-content-between">
            {{-- Tombol Tambah --}}
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="fas fa-plus"></i> Tambah Menu
            </button>

            {{-- Tombol Hapus Terpilih --}}
            <button type="submit" class="btn btn-danger shadow-sm" onclick="return confirm('Yakin ingin menghapus item yang terpilih?')">
                <i class="fas fa-trash"></i> Hapus Terpilih
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%;"><input type="checkbox" id="checkAll"></th>
                        <th style="width: 15%;">Tanggal</th>
                        <th style="width: 20%;">Menu Makanan</th>
                        <th>Sekolah yang Dilayani</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td>
                                {{-- Checkbox untuk Hapus Terpilih --}}
                                <input type="checkbox" name="check[]" value="{{ $menu->id }}">
                            </td>
                            <td>{{ \Carbon\Carbon::parse($menu->tanggal)->isoFormat('D MMMM Y') }}</td>
                            <td>{{ $menu->menu }}</td>
                            <td>
                                @if($menu->sekolah)
                                    <span class="badge bg-primary text-white me-1">{{ $menu->sekolah->nama_sekolah }}</span>
                                @else
                                    <span class="text-danger">Sekolah tidak ditemukan/terhapus</span>
                                @endif
                            </td>
                            <td>
                                {{-- Tombol Edit --}}
                                <button type="button" class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal-{{ $menu->id }}">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                
                                {{-- PERBAIKAN: Tombol Delete Satuan diubah menjadi button biasa --}}
                                {{-- Form submission akan dilakukan oleh JavaScript (deleteSingle) --}}
                                <button type="button" 
                                        class="btn btn-sm btn-danger" 
                                        onclick="deleteSingle({{ $menu->id }}, '{{ \Carbon\Carbon::parse($menu->tanggal)->format('d/m/Y') }}')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data menu harian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
    {{-- END: Form Hapus Terpilih --}}

    {{-- Form tersembunyi untuk Hapus Tunggal (Digunakan oleh JS) --}}
    <form id="single-delete-form" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

</div>

{{-- =========================================== --}}
{{--             MODAL TAMBAH (CREATE)           --}}
{{-- =========================================== --}}
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('menu.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="tambahModalLabel">Tambah Menu Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Input Tanggal --}}
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Menu</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
                        @error('tanggal') <div class="text-danger mt-1">{{ $message }}</div> @enderror 
                    </div>
                    
                    {{-- Input Nama Menu --}}
                    <div class="mb-3">
                        <label for="menu" class="form-label">Nama Menu Makanan (Maks 20 Karakter)</label>
                        <input type="text" class="form-control" id="menu" name="menu" value="{{ old('menu') }}" maxlength="20" required>
                        @error('menu') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Input Relasi One-to-Many (Sekolah) --}}
                    <div class="mb-3">
                        <label for="sekolah_id" class="form-label">Sekolah yang Dilayani (Wajib dipilih satu)</label>
                        <select name="sekolah_id" id="sekolah_id" class="form-select" required> 
                             <option value="" disabled selected>-- Pilih Sekolah --</option>
                            @foreach($sekolahs ?? [] as $sekolah)
                                <option value="{{ $sekolah->id }}" {{ old('sekolah_id') == $sekolah->id ? 'selected' : '' }}>
                                    {{ $sekolah->nama_sekolah }}
                                </option>
                            @endforeach
                        </select>
                        @error('sekolah_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror 
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================================== --}}
{{--              MODAL EDIT (UPDATE)            --}}
{{-- =========================================== --}}
@foreach($menus as $menu)
    @php
        $formatted_date = \Carbon\Carbon::parse($menu->tanggal)->format('Y-m-d');
        $connected_sekolah_id = $menu->sekolah_id; 
    @endphp
    <div class="modal fade" id="editModal-{{ $menu->id }}" tabindex="-1" aria-labelledby="editModalLabel-{{ $menu->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('menu.update', $menu->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title" id="editModalLabel-{{ $menu->id }}">Edit Menu: {{ $menu->menu }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Input Tanggal --}}
                        <div class="mb-3">
                            <label for="tanggal-{{ $menu->id }}" class="form-label">Tanggal Menu</label>
                            <input type="date" class="form-control" id="tanggal-{{ $menu->id }}" name="tanggal" value="{{ old('tanggal', $formatted_date) }}" required>
                             @error('tanggal') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Input Nama Menu --}}
                        <div class="mb-3">
                            <label for="menu-{{ $menu->id }}" class="form-label">Nama Menu Makanan</label>
                            <input type="text" class="form-control" id="menu-{{ $menu->id }}" name="menu" value="{{ old('menu', $menu->menu) }}" maxlength="20" required>
                            @error('menu') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Input Relasi One-to-Many (Sekolah) --}}
                        <div class="mb-3">
                            <label for="sekolah_id-{{ $menu->id }}" class="form-label">Sekolah yang Dilayani</label>
                            <select name="sekolah_id" id="sekolah_id-{{ $menu->id }}" class="form-select" required>
                                @foreach($sekolahs ?? [] as $sekolah)
                                    <option value="{{ $sekolah->id }}" 
                                        {{ old('sekolah_id', $connected_sekolah_id) == $sekolah->id ? 'selected' : '' }}>
                                        {{ $sekolah->nama_sekolah }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sekolah_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success">Perbarui Menu</button>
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
        var form = document.getElementById('delete-selected-form');
        var checkboxes = form.querySelectorAll('input[name="check[]"]');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = this.checked;
        }
    }

    /**
     * Fungsi untuk menghapus menu tunggal menggunakan form tersembunyi.
     * @param {number} id - ID menu yang akan dihapus.
     * @param {string} tanggal - Tanggal menu untuk konfirmasi.
     */
    function deleteSingle(id, tanggal) {
        if (confirm('Yakin menghapus menu tanggal ' + tanggal + '?')) {
            const form = document.getElementById('single-delete-form');
            // PERBAIKAN: Gunakan placeholder '__ID__' untuk memenuhi parameter route Laravel saat kompilasi Blade.
            // Kemudian, ganti placeholder tersebut dengan ID yang sebenarnya di JavaScript.
            const routeTemplate = '{{ route('menu.destroy', ['id' => '__ID__']) }}'; 
            form.action = routeTemplate.replace('__ID__', id); 
            form.submit();
        }
    }
</script>

</body>
</html>
