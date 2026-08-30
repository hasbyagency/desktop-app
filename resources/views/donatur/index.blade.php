<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Donatur - NativePHP</title>
    @vite(['resources/js/app.js'])
</head>

<body class="bg-light p-4">
    <div class="container-fluid">
        <h2 class="mb-4">Data Donatur (Desktop App)</h2>

        {{-- Notifikasi Sukses / Gagal --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row">
            {{-- Form Tambah Data --}}
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Tambah Donatur Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('donatur.store') }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Kode Donatur</label>
                                <input type="text" name="kode_donatur" class="form-control" required placeholder="Contoh: DNR001">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Sapaan</label>
                                <select name="sapaan" class="form-select" required>
                                    <option value="Bapak">Bapak</option>
                                    <option value="Ibu">Ibu</option>
                                    <option value="Sdr">Sdr</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="nomor_handphone" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">NPWZ</label>
                                    <input type="text" name="npwz" class="form-control">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">NPWP</label>
                                    <input type="text" name="npwp" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Kirim ke API</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Tabel Tampil Data API --}}
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Donatur dari Server API</h5>
                        <a href="{{ route('donatur.index') }}" class="btn btn-sm btn-light">Refresh Data</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>No. HP</th>
                                        <th>Alamat</th>
                                        <th>Status Sync</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($donaturs as $donatur)
                                    <tr>
                                        <td><span class="badge bg-info text-dark">{{ $donatur->kode_donatur }}</span></td>
                                        <td>{{ $donatur->sapaan }} {{ $donatur->nama }}</td>
                                        <td>{{ $donatur->nomor_handphone ?? '-' }}</td>
                                        <td>{{ $donatur->alamat ?? '-' }}</td>
                                        <td>
                                            @if($donatur->is_synced)
                                            <span class="badge bg-success">Tersinkronisasi</span>
                                            @else
                                            <span class="badge bg-warning text-dark">Pending (Offline)</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data di database lokal.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>