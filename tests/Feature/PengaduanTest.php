<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_bisa_kirim_aduan_dan_admin_bisa_melihat(): void
    {
        $this->get('/pengaduan')->assertOk();
        $this->post('/pengaduan', ['nama' => 'Budi', 'email' => 'budi@example.com', 'kategori' => 'Buku Hilang', 'deskripsi' => 'Buku hilang'])
            ->assertRedirect('/pengaduan');
        $admin = User::create(['username' => 'bos', 'password' => 'rahasia', 'role' => 'admin']);
        $this->actingAs($admin)->get('/daftar-aduan')->assertOk()->assertSee('Budi');
        $this->get('/pengaduan/1/edit')->assertOk();
        $this->get('/penerbit')->assertOk();
    }
}
