<?php

namespace Tests\Unit\Services;

use App\Models\Admin;
use App\Models\Barang;
use App\Models\Kategori;
use App\Services\Admin\FoundItems\FoundItemExportService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FoundItemExportServiceTest extends TestCase
{
    public function test_export_succeeds_with_missing_or_webp_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('barang-temuan/test.webp', 'not-a-real-webp');

        $admin = new Admin(['nama' => 'Petugas Loket', 'email' => 'petugas@example.com']);
        $kategori = new Kategori(['nama_kategori' => 'Elektronik']);

        $barangMissing = new Barang([
            'nama_barang' => 'Dompet Hitam',
            'status_barang' => 'tersedia',
            'foto_barang' => 'barang-temuan/tidak-ada.jpg',
        ]);
        $barangMissing->id = 101;
        $barangMissing->setRelation('admin', $admin);
        $barangMissing->setRelation('kategori', $kategori);

        $barangWebp = new Barang([
            'nama_barang' => 'Kacamata Baca',
            'status_barang' => 'tersedia',
            'foto_barang' => 'barang-temuan/test.webp',
        ]);
        $barangWebp->id = 102;
        $barangWebp->setRelation('admin', $admin);
        $barangWebp->setRelation('kategori', $kategori);

        $service = new FoundItemExportService;

        $responseMissing = $service->export($barangMissing);
        $this->assertSame(200, $responseMissing->getStatusCode());
        $this->assertStringContainsString('application/pdf', (string) $responseMissing->headers->get('content-type'));

        $responseWebp = $service->export($barangWebp);
        $this->assertSame(200, $responseWebp->getStatusCode());
        $this->assertStringContainsString('application/pdf', (string) $responseWebp->headers->get('content-type'));
    }
}
