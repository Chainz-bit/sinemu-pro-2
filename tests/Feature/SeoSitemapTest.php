<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanBarangHilang;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Support\WorkflowStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeoSitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_seo_meta_tags_and_structured_data(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:description"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"SiNemu"', false);
    }

    public function test_public_detail_pages_render_item_specific_seo_metadata(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();
        $kategori = Kategori::query()->create(['nama_kategori' => 'Elektronik']);

        $barang = Barang::query()->create([
            'admin_id' => $admin->id,
            'user_id' => $user->id,
            'kategori_id' => $kategori->id,
            'nama_barang' => 'Dompet Kulit Hitam',
            'deskripsi' => 'Ditemukan dekat alun-alun',
            'lokasi_ditemukan' => 'Kecamatan Sindang',
            'tanggal_ditemukan' => now()->subDay()->toDateString(),
            'status_barang' => 'tersedia',
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => $admin->id,
            'verified_at' => now(),
            'tampil_di_home' => true,
        ]);

        $laporan = LaporanBarangHilang::query()->create([
            'user_id' => $user->id,
            'nama_barang' => 'Kunci Motor Honda',
            'kategori_barang' => 'Lainnya',
            'lokasi_hilang' => 'Kecamatan Indramayu',
            'tanggal_hilang' => now()->subDays(2)->toDateString(),
            'keterangan' => 'Gantungan warna biru',
            'sumber_laporan' => 'lapor_hilang',
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => $admin->id,
            'verified_at' => now(),
            'tampil_di_home' => true,
        ]);

        $foundResponse = $this->get(route('home.found-detail', $barang));
        $foundResponse->assertOk();
        $foundResponse->assertSee('<title>Dompet Kulit Hitam — Barang Temuan | SiNemu</title>', false);
        $foundResponse->assertSee('<meta name="description" content="Laporan Barang Temuan: Dompet Kulit Hitam di Kecamatan Sindang.', false);

        $lostResponse = $this->get(route('home.lost-detail', $laporan));
        $lostResponse->assertOk();
        $lostResponse->assertSee('<title>Kunci Motor Honda — Barang Hilang | SiNemu</title>', false);
        $lostResponse->assertSee('<meta name="description" content="Laporan Barang Hilang: Kunci Motor Honda di Kecamatan Indramayu.', false);
    }

    public function test_sitemap_xml_contains_only_published_and_verified_public_urls(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();
        $kategori = Kategori::query()->create(['nama_kategori' => 'Elektronik']);

        $publishedFound = Barang::query()->create([
            'admin_id' => $admin->id,
            'user_id' => $user->id,
            'kategori_id' => $kategori->id,
            'nama_barang' => 'Barang Publik',
            'deskripsi' => 'Publik',
            'lokasi_ditemukan' => 'Kecamatan Sindang',
            'tanggal_ditemukan' => now()->subDay()->toDateString(),
            'status_barang' => 'tersedia',
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => $admin->id,
            'verified_at' => now(),
            'tampil_di_home' => true,
        ]);

        $unpublishedFound = Barang::query()->create([
            'admin_id' => $admin->id,
            'user_id' => $user->id,
            'kategori_id' => $kategori->id,
            'nama_barang' => 'Barang Privat',
            'deskripsi' => 'Privat',
            'lokasi_ditemukan' => 'Kecamatan Sindang',
            'tanggal_ditemukan' => now()->subDay()->toDateString(),
            'status_barang' => 'tersedia',
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => $admin->id,
            'verified_at' => now(),
            'tampil_di_home' => false,
        ]);

        $unverifiedFound = Barang::query()->create([
            'admin_id' => $admin->id,
            'user_id' => $user->id,
            'kategori_id' => $kategori->id,
            'nama_barang' => 'Barang Belum Verifikasi',
            'deskripsi' => 'Belum verifikasi',
            'lokasi_ditemukan' => 'Kecamatan Sindang',
            'tanggal_ditemukan' => now()->subDay()->toDateString(),
            'status_barang' => 'tersedia',
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => null,
            'verified_at' => null,
            'tampil_di_home' => true,
        ]);

        $publishedLost = LaporanBarangHilang::query()->create([
            'user_id' => $user->id,
            'nama_barang' => 'Laporan Publik',
            'kategori_barang' => 'Elektronik',
            'lokasi_hilang' => 'Kecamatan Sindang',
            'tanggal_hilang' => now()->subDays(2)->toDateString(),
            'keterangan' => 'Publik',
            'sumber_laporan' => 'lapor_hilang',
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => $admin->id,
            'verified_at' => now(),
            'tampil_di_home' => true,
        ]);

        $submittedLost = LaporanBarangHilang::query()->create([
            'user_id' => $user->id,
            'nama_barang' => 'Laporan Baru Submitted',
            'kategori_barang' => 'Elektronik',
            'lokasi_hilang' => 'Kecamatan Sindang',
            'tanggal_hilang' => now()->subDays(2)->toDateString(),
            'keterangan' => 'Belum approved',
            'sumber_laporan' => 'lapor_hilang',
            'status_laporan' => WorkflowStatus::REPORT_SUBMITTED,
            'verified_by_admin_id' => $admin->id,
            'verified_at' => now(),
            'tampil_di_home' => true,
        ]);

        $response = $this->get(route('sitemap'));

        $response->assertOk();
        $contentType = (string) $response->headers->get('Content-Type');
        $this->assertStringContainsString('application/xml', $contentType);

        $content = (string) $response->getContent();
        $xml = simplexml_load_string($content);
        $this->assertNotFalse($xml);

        $locs = [];
        foreach ($xml->url as $urlNode) {
            $locs[] = (string) $urlNode->loc;
        }

        $this->assertContains(route('home'), $locs);
        $this->assertContains(route('home.found-detail', $publishedFound->id), $locs);
        $this->assertContains(route('home.lost-detail', $publishedLost->id), $locs);
        $this->assertNotContains(route('home.found-detail', $unpublishedFound->id), $locs);
        $this->assertNotContains(route('home.found-detail', $unverifiedFound->id), $locs);
        $this->assertNotContains(route('home.lost-detail', $submittedLost->id), $locs);
    }

    public function test_square_favicon_and_og_image_assets_exist_with_expected_dimensions(): void
    {
        $expectedImages = [
            'img/favicon-192.png' => [192, 192],
            'img/favicon-48.png' => [48, 48],
            'img/apple-touch-icon.png' => [180, 180],
            'img/og-image.png' => [1200, 630],
        ];

        foreach ($expectedImages as $relativePath => [$expectedWidth, $expectedHeight]) {
            $fullPath = public_path($relativePath);
            $this->assertFileExists($fullPath);
            $size = getimagesize($fullPath);
            $this->assertIsArray($size);
            $this->assertSame($expectedWidth, $size[0], "Unexpected width for {$relativePath}");
            $this->assertSame($expectedHeight, $size[1], "Unexpected height for {$relativePath}");
        }

        $faviconIco = public_path('favicon.ico');
        $this->assertFileExists($faviconIco);
        $this->assertGreaterThan(0, filesize($faviconIco));
    }

    public function test_homepage_uses_square_favicons_og_image_and_clean_footer(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('favicon-192.png', false);
        $response->assertSee('favicon-48.png', false);
        $response->assertSee('apple-touch-icon.png', false);
        $response->assertSee('og-image.png', false);
        $response->assertSee('BUILT FOR COMMUNITY', false);
        $response->assertDontSee('Ã‚Â·', false);

        $content = (string) $response->getContent();
        $this->assertSame(1, preg_match('/<footer\b.*?<\/footer>/s', $content, $matches));
        $this->assertStringNotContainsString('href="#"', $matches[0]);
    }

    public function test_custom_cute_404_page_is_rendered_for_missing_routes(): void
    {
        $response = $this->get('/halaman-tidak-ditemukan-test-404');

        $response->assertNotFound();
        $response->assertSee('Waduh! Halamannya Ikut Hilang Nih', false);
        $response->assertSee('chatbot-icon.png', false);
        $response->assertSee('Kembali ke Beranda', false);
        $response->assertSee('noindex, nofollow', false);
    }

    private function createUser(): User
    {
        $user = User::query()->create([
            'name' => 'SEO User',
            'nama' => 'SEO User',
            'username' => 'seo-user',
            'email' => 'seo-user@example.com',
            'nomor_telepon' => '081111111199',
            'password' => 'password123',
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function createAdmin(): Admin
    {
        $superAdmin = SuperAdmin::query()->create([
            'nama' => 'Super Admin SEO',
            'email' => 'seo-super@example.com',
            'username' => 'seo-super',
            'password' => Hash::make('password123'),
        ]);

        return Admin::query()->create([
            'super_admin_id' => $superAdmin->id,
            'nama' => 'Admin SEO',
            'email' => 'seo-admin@example.com',
            'username' => 'seo-admin',
            'password' => Hash::make('password123'),
            'instansi' => 'Kampus SINEMU',
            'kecamatan' => 'Sindang',
            'alamat_lengkap' => 'Jl. SEO No. 1',
            'status_verifikasi' => Admin::STATUS_ACTIVE,
            'lat' => -6.322,
            'lng' => 108.324,
        ]);
    }
}
