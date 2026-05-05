@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-header">
                    <h5 class="page-title mb-0">Riwayat Permintaan Saya</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Riwayat Permintaan Terakhir (10)</h5>
                    </div>
                    <div class="card-body">
                        @if($histori->isEmpty())
                            <p class="text-muted">Belum ada riwayat permintaan.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Barang</th>
                                            <th>Jumlah</th>
                                            <th>Keperluan</th>
                                            <th>Status</th>
                                            <th>Tanggal Dibuat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($histori as $item)
                                        <tr>
                                            <td>#{{ $item->id }}</td>
                                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                                            <td>{{ $item->jumlah }}</td>
                                            <td>{{ $item->keperluan ?? '-' }}</td>
                                            <td>
                                                <span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                                            </td>
                                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        <div class="mt-4">
                            <a href="/permintaan" class="btn btn-primary">
                                <i class="ti ti-plus"></i> Buat Permintaan Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

