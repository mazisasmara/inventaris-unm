<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Bahan;
use App\Models\Laboratorium;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InventarisSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_displays_inventory_with_a_partial_name_match(): void
    {
        Alat::create([
            'kode_alat' => 'ALT-001',
            'nama' => 'Kabel HDMI',
            'is_active' => true,
        ]);
        Alat::create([
            'kode_alat' => 'ALT-002',
            'nama' => 'Keyboard',
            'is_active' => true,
        ]);
        Bahan::create([
            'kode_bahan' => 'BHN-001',
            'nama' => 'Kabel UTP',
            'satuan' => 'meter',
            'is_active' => true,
        ]);
        Laboratorium::create([
            'kode_lab' => 'LAB-001',
            'nama' => 'Laboratorium Komputer',
            'is_active' => true,
        ]);
        Alat::create([
            'kode_alat' => 'ALT-003',
            'nama' => 'Mouse',
            'is_active' => true,
        ]);

        $response = Livewire::test('inventaris.index')
            ->set('kataKunci', 'K');

        $response->assertSet('kataKunci', 'K');
        $response->assertSee('Kabel HDMI');
        $response->assertSee('Keyboard');
        $response->assertSee('Kabel UTP');
        $response->assertSee('Laboratorium Komputer');
        $response->assertDontSee('Mouse');
    }

    public function test_inventory_page_uses_the_search_query_from_the_url(): void
    {
        Alat::create([
            'kode_alat' => 'ALT-001',
            'nama' => 'Monitor',
            'is_active' => true,
        ]);
        Alat::create([
            'kode_alat' => 'ALT-002',
            'nama' => 'Keyboard',
            'is_active' => true,
        ]);

        $this->get(route('inventaris.index', ['q' => 'M']))
            ->assertOk()
            ->assertSee('Monitor')
            ->assertDontSee('Keyboard');
    }
}
