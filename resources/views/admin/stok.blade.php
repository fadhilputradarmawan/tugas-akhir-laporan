@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h5 class="page-title mb-0">Manajemen Stok Barang</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Tampilan Stok Barang</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Total Masuk</th>
                                        <th>Total Keluar</th>
                                        <th>Stok Sedia</th>
                                        <th>Satuan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($barangs as $barang)
                                    <tr>
                                        <td>{{ $barang->id }}</td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td>{{ (int) ($barang->total_masuk ?? 0) }}</td>
                                        <td>{{ (int) ($barang->total_keluar ?? 0) }}</td>
                                        <td>{{ $barang->stok_sedia }}</td>
                                        <td>{{ $barang->satuan }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-success" onclick="openStokMasukModal({{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}')">Tambah Stok</button>
                                            <button class="btn btn-sm btn-danger" onclick="openStokKeluarModal({{ $barang->id }}, '{{ addslashes($barang->nama_barang) }}')">Keluar</button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada barang</td>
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
                        <h5>Riwayat Barang Masuk</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.stok') }}" class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Dari</label>
                                <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Sampai</label>
                                <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('admin.stok') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID Barang Masuk</th>
                                        <th>Waktu Masuk</th>
                                        <th>Nama Barang</th>
                                        <th>Jumlah Barang</th>
                                        <th>Harga Satuan</th>
                                        <th>ID Barang</th>
                                        <th>Nama Barang (Relasi)</th>
                                        <th>Stok Sedia</th>
                                        <th>Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($barangMasuks as $barangMasuk)
                                    <tr>
                                        <td>{{ $barangMasuk->id }}</td>
                                        <td>{{ $barangMasuk->created_at?->format('d-m-Y H:i:s') }}</td>
                                        <td>{{ $barangMasuk->nama_barang }}</td>
                                        <td>{{ $barangMasuk->jumlah_barang }}</td>
                                        <td>Rp {{ number_format($barangMasuk->harga_persatuan, 2, ',', '.') }}</td>
                                        <td>{{ $barangMasuk->barang->id ?? '-' }}</td>
                                        <td>{{ $barangMasuk->barang->nama_barang ?? '-' }}</td>
                                        <td>{{ $barangMasuk->barang->stok_sedia ?? '-' }}</td>
                                        <td>{{ $barangMasuk->barang->satuan ?? '-' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Belum ada data barang masuk pada rentang tanggal ini</td>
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

<div class="modal fade" id="stokMasukModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Stok Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="stokMasukForm">
                <div class="modal-body">
                    <input type="hidden" id="stokMasukBarangId">
                    <div class="mb-3">
                        <label class="form-label">Barang</label>
                        <input type="text" id="stokMasukNamaBarang" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Tambah Stok</label>
                        <input type="number" id="stokMasukJumlah" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Satuan</label>
                        <input type="number" id="stokMasukHargaSatuan" class="form-control" min="0" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="stokKeluarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Stok Keluar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="stokKeluarForm">
                <div class="modal-body">
                    <input type="hidden" id="stokKeluarBarangId">
                    <div class="mb-3">
                        <label class="form-label">Barang</label>
                        <input type="text" id="stokKeluarNamaBarang" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Keluar</label>
                        <input type="number" id="stokKeluarJumlah" class="form-control" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const stokMasukModalElement = document.getElementById('stokMasukModal');
const stokKeluarModalElement = document.getElementById('stokKeluarModal');
const stokMasukModal = window.bootstrap && stokMasukModalElement ? new bootstrap.Modal(stokMasukModalElement) : null;
const stokKeluarModal = window.bootstrap && stokKeluarModalElement ? new bootstrap.Modal(stokKeluarModalElement) : null;

function kirimStokMasuk(id, jumlah, hargaSatuan) {
    return fetch('/admin/stok/masuk/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            jumlah: jumlah,
            harga_satuan: hargaSatuan
        })
    }).then(async r => {
        const data = await r.json();
        if (!r.ok) {
            throw new Error(data.message || 'Gagal menyimpan stok masuk');
        }
        return data;
    });
}

function kirimStokKeluar(id, jumlah) {
    return fetch('/admin/stok/keluar/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({jumlah: jumlah})
    }).then(async r => {
        const data = await r.json();
        if (!r.ok) {
            throw new Error(data.message || 'Gagal menyimpan stok keluar');
        }
        return data;
    });
}

function openStokMasukModal(id, namaBarang) {
    if (!stokMasukModal) {
        const jumlahPrompt = prompt('Jumlah tambah stok untuk ' + namaBarang + ':');
        const hargaPrompt = prompt('Harga satuan:');
        const jumlah = parseInt(jumlahPrompt, 10);
        const hargaSatuan = parseFloat(hargaPrompt);

        if (Number.isNaN(jumlah) || jumlah <= 0 || Number.isNaN(hargaSatuan) || hargaSatuan < 0) {
            alert('Input jumlah atau harga satuan tidak valid.');
            return;
        }

        kirimStokMasuk(id, jumlah, hargaSatuan)
            .then(data => {
                if (data.success) {
                    alert('Stok barang berhasil ditambahkan.');
                    location.reload();
                }
            })
            .catch(error => alert(error.message));

        return;
    }

    document.getElementById('stokMasukBarangId').value = id;
    document.getElementById('stokMasukNamaBarang').value = namaBarang;
    document.getElementById('stokMasukJumlah').value = '';
    document.getElementById('stokMasukHargaSatuan').value = '';
    stokMasukModal.show();
}

function openStokKeluarModal(id, namaBarang) {
    if (!stokKeluarModal) {
        const jumlahPrompt = prompt('Jumlah keluar untuk ' + namaBarang + ':');
        const jumlah = parseInt(jumlahPrompt, 10);

        if (Number.isNaN(jumlah) || jumlah <= 0) {
            alert('Input jumlah keluar tidak valid.');
            return;
        }

        kirimStokKeluar(id, jumlah)
            .then(data => {
                if (data.success) {
                    alert('Stok barang berhasil dikeluarkan.');
                    location.reload();
                }
            })
            .catch(error => alert(error.message));

        return;
    }

    document.getElementById('stokKeluarBarangId').value = id;
    document.getElementById('stokKeluarNamaBarang').value = namaBarang;
    document.getElementById('stokKeluarJumlah').value = '';
    stokKeluarModal.show();
}

document.getElementById('stokMasukForm').addEventListener('submit', function (event) {
    event.preventDefault();
    const id = document.getElementById('stokMasukBarangId').value;
    const jumlah = parseInt(document.getElementById('stokMasukJumlah').value, 10);
    const hargaSatuan = parseFloat(document.getElementById('stokMasukHargaSatuan').value);

    kirimStokMasuk(id, jumlah, hargaSatuan).then(data => {
        if (data.success) {
            if (stokMasukModal) {
                stokMasukModal.hide();
            }
            alert('Stok barang berhasil ditambahkan.');
            location.reload();
        }
    }).catch(error => {
        alert(error.message);
    });
});

document.getElementById('stokKeluarForm').addEventListener('submit', function (event) {
    event.preventDefault();
    const id = document.getElementById('stokKeluarBarangId').value;
    const jumlah = parseInt(document.getElementById('stokKeluarJumlah').value, 10);

    kirimStokKeluar(id, jumlah).then(data => {
            if (data.success) {
                if (stokKeluarModal) {
                    stokKeluarModal.hide();
                }
                alert('Stok barang berhasil dikeluarkan.');
                location.reload();
            }
        }).catch(error => {
            alert(error.message);
        });
});
</script>
@endsection

