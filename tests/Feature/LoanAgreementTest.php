<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Bahan;
use App\Models\Laboratorium;
use App\Models\PeminjamanAlat;
use App\Models\PeminjamanLab;
use App\Models\PengambilanBahan;
use App\Models\UnitAlat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LoanAgreementTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_loan_forms_require_the_agreement(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test('peminjaman-lab.create')
            ->call('submit')
            ->assertHasErrors(['menyetujui_ketentuan' => 'accepted']);

        Livewire::test('peminjaman-alat.create')
            ->call('simpan')
            ->assertHasErrors(['menyetujui_ketentuan' => 'accepted']);

        Livewire::test('pengambilan-bahan.create')
            ->call('ajukan')
            ->assertHasErrors(['menyetujui_ketentuan' => 'accepted']);

        $this->assertDatabaseCount('loan_agreements', 0);
    }

    public function test_successful_loans_store_an_agreement_for_each_loan_type(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->submitLaboratoryLoan();
        $this->submitEquipmentLoan();
        $this->submitMaterialLoan();

        $laboratoryLoan = PeminjamanLab::sole();
        $equipmentLoan = PeminjamanAlat::sole();
        $materialLoan = PengambilanBahan::sole();

        $this->assertDatabaseHas('loan_agreements', [
            'user_id' => $user->id,
            'loan_type' => 'laboratorium',
            'loan_id' => $laboratoryLoan->id,
        ]);
        $this->assertDatabaseHas('loan_agreements', [
            'user_id' => $user->id,
            'loan_type' => 'peralatan',
            'loan_id' => $equipmentLoan->id,
        ]);
        $this->assertDatabaseHas('loan_agreements', [
            'user_id' => $user->id,
            'loan_type' => 'bahan',
            'loan_id' => $materialLoan->id,
        ]);
        $this->assertDatabaseCount('loan_agreements', 3);
        $this->assertNotNull($laboratoryLoan->created_at);
        $this->assertNotNull($equipmentLoan->created_at);
    }

    private function submitLaboratoryLoan(): void
    {
        $laboratorium = Laboratorium::create([
            'kode_lab' => 'LAB-001',
            'nama' => 'Laboratorium Pengujian',
            'is_active' => true,
        ]);
        Livewire::test('peminjaman-lab.create')
            ->set('laboratorium_id', (string) $laboratorium->id)
            ->set('tujuan', 'Praktikum pengujian laboratorium')
            ->set('menyetujui_ketentuan', true)
            ->call('submit')
            ->assertHasNoErrors();
    }

    private function submitEquipmentLoan(): void
    {
        $alat = Alat::create([
            'kode_alat' => 'ALT-001',
            'nama' => 'Multimeter',
            'is_active' => true,
        ]);
        UnitAlat::create([
            'alat_id' => $alat->id,
            'kode_inventaris' => 'INV-001',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);
        Livewire::test('peminjaman-alat.create')
            ->set('items', [['alat_id' => (string) $alat->id, 'jumlah' => 1]])
            ->set('tujuan', 'Praktikum pengukuran listrik')
            ->set('menyetujui_ketentuan', true)
            ->call('simpan')
            ->assertHasNoErrors();
    }

    private function submitMaterialLoan(): void
    {
        $bahan = Bahan::create([
            'kode_bahan' => 'BHN-001',
            'nama' => 'Kertas Indikator',
            'satuan' => 'lembar',
            'stok' => 10,
            'is_active' => true,
        ]);

        Livewire::test('pengambilan-bahan.create')
            ->set('tujuan', 'Praktikum pengujian bahan')
            ->set('items', [['bahan_id' => (string) $bahan->id, 'jumlah' => 2]])
            ->set('menyetujui_ketentuan', true)
            ->call('ajukan')
            ->assertHasNoErrors();
    }
}
