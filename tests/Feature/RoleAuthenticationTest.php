<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Area;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RoleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_navbar_for_each_original_role(): void
    {
        foreach (['admin', 'petugas', 'customer', 'pengguna'] as $role) {
            $user = User::create(['username' => $role, 'password' => 'test-password', 'role' => $role]);
            $this->withSession(['url.intended' => url('/daftar-aduan')])
                ->post('/login', ['username' => $role, 'password' => 'test-password'])
                ->assertRedirect('/');
            $this->assertAuthenticatedAs($user);
            $this->get('/login')->assertRedirect('/');
            $page = $this->get('/area')->assertOk()->assertSee($role)->assertSee('Logout')->assertDontSee('Login Admin');
            if (in_array($role, ['customer', 'pengguna'])) $page->assertDontSee('+ Tambah Area');
            else $page->assertSee('+ Tambah Area');
            $this->post('/logout')->assertRedirect('/');
            $this->assertGuest();
        }
    }

    public function test_guest_and_wrong_password(): void
    {
        $this->get('/area')->assertOk()->assertSee('Login')->assertDontSee('Login Admin');
        $this->get('/area/tambah')->assertRedirect('/login');
        User::create(['username'=>'admin','password'=>'correct','role'=>'admin']);
        $this->post('/login',['username'=>'admin','password'=>'wrong'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_permission_matrix_and_server_side_enforcement(): void
    {
        foreach (['admin', 'petugas', 'pengguna', 'customer'] as $role) {
            $user = User::create(['username'=>$role,'password'=>'test','role'=>$role]);
            $this->actingAs($user);
            $area = Area::create(['nama_area'=>'Test','nomor_lantai'=>'1','ada_stopkontak'=>true,'ada_wifi'=>true,'ketersediaan_area'=>'tersedia']);
            $canEdit = in_array($role, ['admin','petugas']);
            $this->assertSame($canEdit, Gate::allows('tambah-area'));
            $this->assertSame($canEdit, Gate::allows('create', Area::class));
            $this->assertSame($canEdit, Gate::allows('edit-area'));
            $this->assertSame($role==='admin', Gate::allows('hapus-area'));
            $aduan = new \App\Models\Pengaduan(['status'=>'Pending']);
            $this->assertSame(in_array($role,['admin','customer']), Gate::allows('update', $aduan));
            $this->assertSame($role==='admin', Gate::allows('delete', $aduan));
            $aduan->status='Selesai';
            $this->assertSame($role==='admin', Gate::allows('update', $aduan));
            $this->assertSame($canEdit, Gate::allows('update', $area));
            $this->assertSame($role==='admin', Gate::allows('delete', $area));
            $this->get('/area/tambah')->assertStatus($canEdit ? 200 : 403);
            $this->get('/area/'.$area->id_area.'/edit')->assertStatus($canEdit ? 200 : 403);
            $payload=['nama_area'=>'Updated','nomor_lantai'=>'2','ada_stopkontak'=>1,'ada_wifi'=>0,'ketersediaan_area'=>'tersedia'];
            $this->post('/area',$payload)->assertStatus($canEdit ? 302 : 403);
            $this->put('/area/'.$area->id_area,$payload)->assertStatus($canEdit ? 302 : 403);
            $this->delete('/area/'.$area->id_area)->assertStatus($role==='admin' ? 302 : 403);
            $this->assertSame(in_array($role,['admin','customer']), Gate::allows('akses-pengaduan'));
            $this->assertSame($role==='customer', Gate::allows('akses-customer'));
        }
    }

    public function test_seeding_is_repeatable_and_preserves_existing_admin_and_passwords(): void
    {
        $nada=User::create(['username'=>'nada','password'=>'keep-this','role'=>'admin']);
        $before=$nada->password;
        $this->seed();
        $this->seed();
        $this->assertSame(8,User::count());
        $this->assertSame($before,$nada->fresh()->password);
        $this->assertDatabaseHas('users',['username'=>'admin','role'=>'admin']);
        $this->assertDatabaseHas('users',['username'=>'petugas','role'=>'petugas']);
        $this->assertDatabaseHas('users',['username'=>'pengguna','role'=>'pengguna']);
    }

    public function test_new_database_can_seed_all_original_roles(): void
    {
        $this->seed();
        foreach (['admin','petugas','customer','pengguna'] as $role) {
            $user=User::where('username',$role)->firstOrFail();
            $this->assertSame($role,$user->role);
            $this->assertTrue(Hash::check($role.'123',$user->password));
        }
        foreach (['jaky','nada','timothy','rizki'] as $nama) {
            $anggota=User::where('username',$nama)->firstOrFail();
            $this->assertSame('anggota',$anggota->role);
            $this->assertNotNull($anggota->nomor_kartu);
            $this->assertTrue(Hash::check($nama.'123',$anggota->password));
        }
        $user=User::create(['username'=>'new-user','password'=>'test']);
        $this->assertSame('pengguna',$user->fresh()->role);
    }
}
