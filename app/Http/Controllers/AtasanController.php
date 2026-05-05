<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use Illuminate\Http\Request;

class AtasanController extends Controller
{
    public function approvalIndex()
    {
        $permintaanList = Permintaan::with(['user', 'barang'])
            ->where('status', Permintaan::STATUS_VERIFIED)
            ->where(function ($query) {
                $query->where('requires_atasan_approval', true)
                    ->orWhere('jumlah', '>', Permintaan::ATASAN_APPROVAL_THRESHOLD);
            })
            ->latest()
            ->get();

        return view('atasan.approval', compact('permintaanList'));
    }

    public function approval(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $permintaan = Permintaan::findOrFail($id);
        if ($permintaan->status !== Permintaan::STATUS_VERIFIED) {
            return back()->with('error', 'Permintaan tidak bisa diproses karena belum terverifikasi admin.');
        }

        if (! $permintaan->needsAtasanApproval()) {
            return back()->with('error', 'Permintaan ini tidak memerlukan persetujuan pimpinan.');
        }

        $status = $request->status === 'disetujui'
            ? Permintaan::STATUS_APPROVED
            : Permintaan::STATUS_REJECTED;

        $permintaan->update(['status' => $status]);

        session()->flash('success', 'Permintaan #' . $id . ' ' . ($status === Permintaan::STATUS_APPROVED ? 'disetujui' : 'ditolak'));
        return back();
    }
}

