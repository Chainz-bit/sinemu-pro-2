<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Models\Wilayah;
use App\Support\IndramayuDistricts;
use Database\Seeders\IndramayuManagerAccountsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IndramayuManagerAccountsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_all_31_active_district_admins_and_updates_existing_in_place(): void
    {
        $superAdmin = SuperAdmin::query()->create([
            'nama' => 'Super Seeder',
            'email' => 'super-seeder@example.com',
            'username' => 'superseeder',
            'password' => Hash::make('secret123'),
        ]);

        $indramayuRegion = Wilayah::query()->create([
            'nama_wilayah' => 'Kecamatan Indramayu',
            'lat' => -6.3264,
            'lng' => 108.3227,
        ]);

        $existingAdmin = Admin::query()->create([
            'super_admin_id' => $superAdmin->id,
            'region_id' => $indramayuRegion->id,
            'nama' => 'Admin Lama Indramayu',
            'email' => 'lama-indramayu@example.com',
            'nomor_telepon' => '081200001111',
            'username' => 'lama_indramayu',
            'password' => Hash::make('passwordlama'),
            'instansi' => 'Indramayu Kota',
            'kecamatan' => 'Indramayu Kota',
            'alamat_lengkap' => 'Jl. Raya Pabean Udik Indramayu, Jawa Barat',
            'status_verifikasi' => Admin::STATUS_ACTIVE,
            'verified_at' => now(),
        ]);

        $kategori = Kategori::query()->create(['nama_kategori' => 'Elektronik']);
        $barang = Barang::query()->create([
            'admin_id' => $existingAdmin->id,
            'region_id' => $indramayuRegion->id,
            'kategori_id' => $kategori->id,
            'nama_barang' => 'Dompet Test Seeder',
            'deskripsi' => 'Dompet hitam untuk test seeder.',
            'lokasi_ditemukan' => 'Alun-alun',
            'tanggal_ditemukan' => now()->toDateString(),
            'status_barang' => 'tersedia',
            'status_laporan' => 'approved',
        ]);

        $this->seed(IndramayuManagerAccountsSeeder::class);
        $this->seed(IndramayuManagerAccountsSeeder::class);

        $this->assertSame(count(IndramayuDistricts::names()), Admin::query()->where('status_verifikasi', Admin::STATUS_ACTIVE)->count());
        $this->assertSame(31, Admin::query()->count());

        $updatedExisting = Admin::query()->findOrFail($existingAdmin->id);
        $this->assertSame('indramayu', $updatedExisting->username);
        $this->assertSame('indramayu@gmail.com', $updatedExisting->email);
        $this->assertSame('Indramayu Kota', $updatedExisting->instansi);
        $this->assertSame('Jl. Raya Pabean Udik Indramayu, Jawa Barat', $updatedExisting->alamat_lengkap);
        $this->assertTrue(Hash::check('12345678', $updatedExisting->password));
        $this->assertSame($existingAdmin->id, (int) $barang->fresh()->admin_id);

        foreach (IndramayuDistricts::names() as $district) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $district) ?? '');
            $admin = Admin::query()->where('username', $slug)->first();

            $this->assertNotNull($admin, "Admin missing for {$district}");
            $this->assertSame($slug.'@gmail.com', $admin->email);
            $this->assertSame(Admin::STATUS_ACTIVE, $admin->status_verifikasi);
            $this->assertNotNull($admin->region_id);
            $this->assertNotNull($admin->pickup_lat);
            $this->assertNotNull($admin->pickup_lng);
        }

        $demoUser = User::query()->where('email', 'user@gmail.com')->first();
        $this->assertNotNull($demoUser);
        $this->assertSame('user', $demoUser->username);
        $this->assertTrue(Hash::check('12345678', $demoUser->password));
    }

    public function test_seeded_accounts_can_login_with_username_and_email(): void
    {
        $this->seed(IndramayuManagerAccountsSeeder::class);

        $this->post(manager_route('login'), [
            'login' => 'terisi',
            'password' => '12345678',
        ])->assertRedirect(manager_route('dashboard'));

        Auth::guard('admin')->logout();

        $this->post(manager_route('login'), [
            'login' => 'terisi@gmail.com',
            'password' => '12345678',
        ])->assertRedirect(manager_route('dashboard'));

        Auth::guard('admin')->logout();

        $this->post(manager_route('login'), [
            'login' => 'kedokanbunder@gmail.com',
            'password' => '12345678',
        ])->assertRedirect(manager_route('dashboard'));

        Auth::guard('admin')->logout();

        $this->post(route('login'), [
            'login' => 'user@gmail.com',
            'password' => '12345678',
        ])->assertRedirect(route('dashboard'));
    }
}
