<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Kategori;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermintaanThresholdApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_final_approve_verified_request_above_threshold(): void
    {
        $admin = $this->makeUser('admin');
        $requester = $this->makeUser('user');
        $barang = $this->makeBarang();

        $permintaan = Permintaan::create([
            'user_id' => $requester->id,
            'barang_id' => $barang->id,
            'jumlah' => Permintaan::ATASAN_APPROVAL_THRESHOLD + 1,
            'keperluan' => 'Pengadaan stok unit kerja',
            'status' => Permintaan::STATUS_VERIFIED,
        ]);

        $response = $this->actingAs($admin)->post(route('verifikasi.update', $permintaan->id), [
            'status' => 'disetujui',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertSame(Permintaan::STATUS_VERIFIED, $permintaan->fresh()->status);
    }

    public function test_admin_can_final_approve_verified_request_within_threshold(): void
    {
        $admin = $this->makeUser('admin');
        $requester = $this->makeUser('user');
        $barang = $this->makeBarang();

        $permintaan = Permintaan::create([
            'user_id' => $requester->id,
            'barang_id' => $barang->id,
            'jumlah' => Permintaan::ATASAN_APPROVAL_THRESHOLD,
            'keperluan' => 'Kebutuhan alat tulis harian',
            'status' => Permintaan::STATUS_VERIFIED,
        ]);

        $response = $this->actingAs($admin)->post(route('verifikasi.update', $permintaan->id), [
            'status' => 'disetujui',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertSame(Permintaan::STATUS_APPROVED, $permintaan->fresh()->status);
    }

    public function test_admin_cannot_final_approve_verified_request_flagged_by_unit_quota(): void
    {
        $admin = $this->makeUser('admin');
        $requester = $this->makeUser('user');
        $barang = $this->makeBarang();

        $permintaan = Permintaan::create([
            'user_id' => $requester->id,
            'barang_id' => $barang->id,
            'jumlah' => Permintaan::ATASAN_APPROVAL_THRESHOLD,
            'keperluan' => 'Pengajuan karena kebutuhan bulanan meningkat',
            'status' => Permintaan::STATUS_VERIFIED,
            'requires_atasan_approval' => true,
            'atasan_approval_reason' => Permintaan::ATASAN_REASON_KUOTA,
        ]);

        $response = $this->actingAs($admin)->post(route('verifikasi.update', $permintaan->id), [
            'status' => 'disetujui',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertSame(Permintaan::STATUS_VERIFIED, $permintaan->fresh()->status);
    }

    public function test_atasan_approval_list_shows_only_requests_requiring_leadership_approval(): void
    {
        $atasan = $this->makeUser('atasan');
        $requester = $this->makeUser('user');
        $barang = $this->makeBarang();

        $high = Permintaan::create([
            'user_id' => $requester->id,
            'barang_id' => $barang->id,
            'jumlah' => Permintaan::ATASAN_APPROVAL_THRESHOLD + 10,
            'keperluan' => 'Kebutuhan acara internal',
            'status' => Permintaan::STATUS_VERIFIED,
        ]);

        $low = Permintaan::create([
            'user_id' => $requester->id,
            'barang_id' => $barang->id,
            'jumlah' => Permintaan::ATASAN_APPROVAL_THRESHOLD,
            'keperluan' => 'Kebutuhan administrasi rutin',
            'status' => Permintaan::STATUS_VERIFIED,
        ]);

        $kuota = Permintaan::create([
            'user_id' => $requester->id,
            'barang_id' => $barang->id,
            'jumlah' => Permintaan::ATASAN_APPROVAL_THRESHOLD,
            'keperluan' => 'Kebutuhan unit melebihi kuota',
            'status' => Permintaan::STATUS_VERIFIED,
            'requires_atasan_approval' => true,
            'atasan_approval_reason' => Permintaan::ATASAN_REASON_KUOTA,
        ]);

        $response = $this->actingAs($atasan)->get(route('approval.index'));

        $response->assertOk();
        $response->assertViewHas('permintaanList', function ($list) use ($high, $low, $kuota) {
            $ids = $list->pluck('id')->all();

            return in_array($high->id, $ids, true)
                && in_array($kuota->id, $ids, true)
                && ! in_array($low->id, $ids, true);
        });
    }

    public function test_request_creation_uses_configurable_monthly_quota_setting(): void
    {
        AppSetting::putValue('unit_monthly_quota', '5');

        $requester = $this->makeUser('user');
        $barang = $this->makeBarangWithStock(100);

        $response = $this->actingAs($requester)->post(route('permintaan.store'), [
            'barang_id' => $barang->id,
            'jumlah' => 10,
            'keperluan' => 'Kebutuhan operasional bulanan',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $permintaan = Permintaan::query()->latest('id')->first();
        $this->assertNotNull($permintaan);
        $this->assertTrue($permintaan->needsAtasanApproval());
        $this->assertSame(Permintaan::ATASAN_REASON_KUOTA, $permintaan->atasan_approval_reason);
    }

    private function makeUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'unit_kerja' => 'Operasional',
        ]);
    }

    private function makeBarang(): Barang
    {
        $kategori = Kategori::query()->create([
            'nama_kategori' => 'ATK Test',
        ]);

        return Barang::query()->create([
            'nama_barang' => 'Kertas A4',
            'stok_sedia' => 500,
            'satuan' => 'rim',
            'kategori_id' => $kategori->id,
        ]);
    }

    private function makeBarangWithStock(int $jumlahStok): Barang
    {
        $barang = $this->makeBarang();

        BarangMasuk::query()->create([
            'barang_id' => $barang->id,
            'nama_barang' => $barang->nama_barang,
            'jumlah_barang' => $jumlahStok,
            'sisa_jumlah' => $jumlahStok,
            'harga_persatuan' => 1000,
        ]);

        $barang->update(['stok_sedia' => $jumlahStok]);

        return $barang;
    }
}
