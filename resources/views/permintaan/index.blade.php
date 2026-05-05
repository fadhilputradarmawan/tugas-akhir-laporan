@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-12">
                <div class="page-title">
                    <div>
                        <h1>Input Permintaan ATK</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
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

                <div class="card">
                    <div class="card-header">
                        <h5>Buat Permintaan Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('permintaan.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Pilih Barang</label>
                                <select name="barang_id" class="form-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barang as $b)
                                    <option value="{{ $b->id }}" @selected(old('barang_id') == $b->id)>
                                        {{ $b->nama_barang }} (Stok: {{ $b->stok_sedia }} {{ $b->satuan }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('barang_id')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah') }}" required>
                                <small class="text-muted">Persetujuan Pimpinan wajib jika jumlah lebih dari {{ \App\Models\Permintaan::ATASAN_APPROVAL_THRESHOLD }} atau total permintaan unit kerja bulan ini melewati kuota {{ \App\Models\Permintaan::UNIT_MONTHLY_QUOTA }}.</small>
                                @error('jumlah')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keperluan</label>
                                <textarea name="keperluan" class="form-control" rows="3" placeholder="Contoh: Kebutuhan operasional front office" required>{{ old('keperluan') }}</textarea>
                                @error('keperluan')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-send"></i> Kirim Permintaan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="ti ti-file-text display-1 text-primary mb-3"></i>
                        <h5>Status Permintaan Anda</h5>
                        <p class="text-muted">{{ auth()->user()->name ?? 'User' }}</p>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-success" style="width: 60%"></div>
                        </div>
                        <small>60% selesai ({{ $pending ?? 8 }} pending)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
