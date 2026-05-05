@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <div>
                        <h1>Approval Permintaan</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Permintaan Menunggu Approval Pimpinan (Batas jumlah atau kuota bulanan unit)</h5>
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
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Alasan Approval Pimpinan</th>
                                        <th>Keperluan</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($permintaanList as $p)
                                    <tr>
                                        <td>#{{ $p->id }}</td>
                                        <td>{{ $p->user->name ?? '-' }}</td>
                                        <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                                        <td>{{ $p->jumlah }}</td>
                                        <td>{{ $p->atasan_approval_reason_label }}</td>
                                        <td>{{ $p->keperluan ?? '-' }}</td>
                                        <td>{{ $p->created_at?->format('Y-m-d') }}</td>
                                        <td>
                                            <form action="{{ route('approval.update', $p->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" name="status" value="disetujui" class="btn btn-success btn-sm me-1">
                                                    <i class="ti ti-check"></i> Setujui
                                                </button>
                                                <button type="submit" name="status" value="ditolak" class="btn btn-danger btn-sm">
                                                    <i class="ti ti-x"></i> Tolak
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Tidak ada data permintaan yang menunggu approval.</td>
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
