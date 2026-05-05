@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <div>
                        <h1>Verifikasi Permintaan</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Permintaan Menurut Tahap Proses</h5>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif
                        @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="alert alert-warning mb-0">
                                    <div class="fw-semibold">Menunggu</div>
                                    <div class="fs-4">{{ $statusCounts['pending'] ?? 0 }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert alert-info mb-0">
                                    <div class="fw-semibold">Terverifikasi</div>
                                    <div class="fs-4">{{ $statusCounts['verified'] ?? 0 }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert alert-success mb-0">
                                    <div class="fw-semibold">Disetujui</div>
                                    <div class="fs-4">{{ $statusCounts['approved'] ?? 0 }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="alert alert-primary mb-0">
                                    <div class="fw-semibold">Siap Diambil</div>
                                    <div class="fs-4">{{ $statusCounts['ready_pickup'] ?? 0 }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="card border mb-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                    <h6 class="mb-0">Unduh Laporan</h6>
                                    <small class="text-muted">Format tersedia: PDF dan Excel</small>
                                </div>
                                @php
                                    $selectedPeriode = request('periode', 'bulanan');
                                    $selectedBulan = (int) request('bulan', now()->month);
                                    $selectedTahun = (int) request('tahun', now()->year);
                                @endphp
                                <form action="{{ route('admin.report.download') }}" method="GET" class="row g-2 align-items-end">
                                    <div class="col-md-3">
                                        <label for="periode" class="form-label mb-1">Periode</label>
                                        <select id="periode" name="periode" class="form-select form-select-sm">
                                            <option value="bulanan" @selected($selectedPeriode === 'bulanan')>Bulanan</option>
                                            <option value="tahunan" @selected($selectedPeriode === 'tahunan')>Tahunan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="bulan" class="form-label mb-1">Bulan</label>
                                        <select id="bulan" name="bulan" class="form-select form-select-sm">
                                            @for($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}" @selected($selectedBulan === $i)>
                                                    {{ \Carbon\Carbon::createFromDate(2024, $i, 1)->translatedFormat('F') }}
                                                </option>
                                            @endfor
                                        </select>
                                        @error('bulan')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label for="tahun" class="form-label mb-1">Tahun</label>
                                        <select id="tahun" name="tahun" class="form-select form-select-sm">
                                            @foreach(($reportYears ?? collect([now()->year])) as $year)
                                                <option value="{{ $year }}" @selected($selectedTahun === (int) $year)>{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="format" class="form-label mb-1">Format</label>
                                        <select id="format" name="format" class="form-select form-select-sm">
                                            <option value="pdf">PDF</option>
                                            <option value="excel">Excel</option>
                                        </select>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="ti ti-download me-1"></i> Unduh Laporan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Unit Kerja</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Keperluan</th>
                                        <th>Detail FIFO</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($permintaanList as $p)
                                    <tr>
                                        <td>#{{ $p->id }}</td>
                                        <td>{{ $p->user->name ?? '-' }}</td>
                                        <td>{{ $p->user->unit_kerja ?? '-' }}</td>
                                        <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                                        <td>{{ $p->jumlah }}</td>
                                        <td>{{ $p->keperluan ?? '-' }}</td>
                                        <td>
                                            @if($p->fifoLogs->isNotEmpty())
                                                <ul class="mb-0 ps-3">
                                                    @foreach($p->fifoLogs as $log)
                                                        <li>
                                                            ID Masuk {{ $log->barang_masuk_id }}: {{ $log->jumlah_terpakai }}
                                                            ({{ $log->barangMasuk?->created_at?->format('Y-m-d H:i') ?? '-' }})
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $p->status_badge_class }}">{{ $p->status_label }}</span>
                                        </td>
                                        <td>{{ $p->created_at?->format('Y-m-d') }}</td>
                                        <td>
                                            <form action="{{ route('verifikasi.update', $p->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @if(in_array($p->status, ['pending', 'verified']))
                                                    @if($p->status === 'pending' || !$p->needsAtasanApproval())
                                                        <button type="submit" name="status" value="disetujui" class="btn btn-success btn-sm me-1">
                                                            <i class="ti ti-check"></i> Setujui
                                                        </button>
                                                    @endif
                                                    <button type="submit" name="status" value="ditolak" class="btn btn-danger btn-sm">
                                                        <i class="ti ti-x"></i> Tolak
                                                    </button>
                                                    @if($p->status === 'pending')
                                                        <small class="d-block text-muted mt-1">Tahap 1: verifikasi admin (pending -> verified).</small>
                                                    @elseif($p->needsAtasanApproval())
                                                        <small class="d-block text-muted mt-1">Menunggu persetujuan Pimpinan: {{ $p->atasan_approval_reason_label }}.</small>
                                                    @else
                                                        <small class="d-block text-muted mt-1">Tahap 2: persetujuan akhir (verified -> approved).</small>
                                                    @endif
                                                @endif

                                                @if($p->status === 'approved')
                                                    <button type="submit" name="status" value="siap_diambil" class="btn btn-info btn-sm">
                                                        <i class="ti ti-package"></i> Siap Diambil
                                                    </button>
                                                    <small class="d-block text-muted mt-1">Tahap 2: barang sudah disiapkan untuk diambil.</small>
                                                @endif

                                                @if($p->status === 'ready_pickup')
                                                    <span class="text-muted">Tidak ada aksi lanjutan</span>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Tidak ada data permintaan pada proses verifikasi saat ini.</td>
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
