@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h5 class="page-title mb-0">Manajemen Master Data</h5>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Pengaturan Kuota Bulanan Unit Kerja</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.settings.unit-monthly-quota.update') }}" class="row g-3 align-items-end">
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label">Kuota Bulanan</label>
                                <input type="number" name="unit_monthly_quota" class="form-control" min="1" value="{{ old('unit_monthly_quota', $unitMonthlyQuota) }}" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">Simpan Kuota</button>
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Permintaan yang membuat total bulanan unit kerja melebihi kuota ini akan wajib persetujuan Pimpinan.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Barang</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.master-data.barang.store') }}" class="row g-3 mb-4">
                            @csrf
                            <div class="col-md-2">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Kategori Barang</label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" class="form-control" value="{{ old('satuan') }}" placeholder="pcs, box, rim" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah_barang" class="form-control" min="1" value="{{ old('jumlah_barang') }}" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Harga Satuan</label>
                                <input type="number" name="harga_satuan" class="form-control" min="0" step="0.01" value="{{ old('harga_satuan') }}" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Tambah Barang</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID_Barang</th>
                                        <th>Nama_Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok_Sedia</th>
                                        <th>Satuan</th>
                                        <th>ID_Barang_masuk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($barangs as $barang)
                                        <tr>
                                            <td>{{ $barang->id_list->implode(', ') }}</td>
                                            <td>{{ $barang->nama_barang }}</td>
                                            <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                            <td>{{ $barang->stok_sedia }}</td>
                                            <td>{{ $barang->satuan }}</td>
                                            <td>
                                                @if($barang->id_barang_masuk_list->isNotEmpty())
                                                    {{ $barang->id_barang_masuk_list->implode(', ') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Belum ada data barang</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Kategori</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.kategori.store') }}" class="row g-3 mb-4">
                            @csrf
                            <div class="col-md-8">
                                <label class="form-label">Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control" required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Tambah Kategori</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID_Kategori</th>
                                        <th>Nama_Kategori</th>
                                        <th>ID_Barang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kategoris as $kategori)
                                        <tr>
                                            <td>{{ $kategori->id }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.kategori.update', $kategori->id) }}" class="d-flex gap-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" class="form-control" required>
                                                    <button type="submit" class="btn btn-warning btn-sm">Ubah</button>
                                                </form>
                                            </td>
                                            <td>
                                                @if($kategori->barangs->isNotEmpty())
                                                    {{ $kategori->barangs->pluck('id')->implode(', ') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.kategori.destroy', $kategori->id) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data kategori</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Barang Masuk</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID_Barang_masuk</th>
                                        <th>nama_barang</th>
                                        <th>jumlah_barang</th>
                                        <th>harga_persatuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($barangMasuks as $barangMasuk)
                                        <tr>
                                            <td>{{ $barangMasuk->id }}</td>
                                            <td>{{ $barangMasuk->nama_barang }}</td>
                                            <td>{{ $barangMasuk->jumlah_barang }}</td>
                                            <td>Rp {{ number_format($barangMasuk->harga_persatuan, 2, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data barang masuk</td>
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
</div>
@endsection
