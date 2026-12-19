<?php

namespace App\Services\Admin\InputItems;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\LaporanBarangHilang;
use App\Models\User;
use App\Support\Media\OptimizedImageUploader;
use App\Support\RoleLabels;
use App\Support\WorkflowStatus;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class InputItemService
{
    public function __construct(private readonly OptimizedImageUploader $imageUploader) {}

    /**
     * @param  array<string, mixed>  $validated
     */
    public function storeLostItem(int $adminId, int $regionId, array $validated, ?UploadedFile $photo): bool
    {
        $reporterName = trim((string) ($validated['nama_pelapor'] ?? ''));
        $reportDate = Carbon::parse((string) $validated['tanggal_waktu'])->toDateString();

        $user = $this->resolveReporter($reporterName);

        if (! $user) {
            return false;
        }

        $keterangan = trim((string) ($validated['deskripsi'] ?? ''));
        $kategori = ! empty($validated['kategori_id'])
            ? Kategori::query()->find((int) $validated['kategori_id'])
            : null;
        $fotoPath = $photo ? $this->imageUploader->upload($photo, 'barang-hilang/'.now()->format('Y/m')) : null;

        $payload = [
            'user_id' => (int) $user->id,
            'kategori_id' => $kategori?->id,
            'kategori_barang' => $kategori?->nama_kategori,
            'nama_barang' => $validated['nama_barang'],
            'lokasi_hilang' => $validated['lokasi'],
            'tanggal_hilang' => $reportDate,
            'keterangan' => $keterangan !== '' ? $keterangan : null,
            'foto_barang' => $fotoPath,
            'region_id' => $regionId,
            'sumber_laporan' => 'lapor_hilang',
            'tampil_di_home' => true,
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => $adminId,
            'verified_at' => now(),
        ];

        try {
            LaporanBarangHilang::create($payload);
        } catch (Throwable $exception) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $exception;
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function storeFoundItem(int $adminId, int $regionId, array $validated, ?UploadedFile $photo): void
    {
        $kategoriId = $validated['kategori_id'] ?? null;

        if (! $kategoriId) {
            $defaultKategori = Kategori::query()->first();
            if (! $defaultKategori) {
                $defaultKategori = Kategori::query()->create(['nama_kategori' => 'Umum']);
            }

            $kategoriId = $defaultKategori->id;
        }

        $deskripsiBase = trim((string) ($validated['deskripsi'] ?? ''));
        $reportDate = Carbon::parse((string) $validated['tanggal_waktu'])->toDateString();
        $metaPelapor = 'Pelapor/Penemu: '.trim((string) $validated['nama_pelapor']);
        $deskripsiGabungan = $deskripsiBase !== '' ? $deskripsiBase.PHP_EOL.PHP_EOL.$metaPelapor : $metaPelapor;

        $fotoPath = $photo ? $this->imageUploader->upload($photo, 'barang-temuan/'.now()->format('Y/m')) : null;

        $payload = [
            'admin_id' => $adminId,
            'kategori_id' => (int) $kategoriId,
            'nama_barang' => $validated['nama_barang'],
            'deskripsi' => $deskripsiGabungan,
            'lokasi_ditemukan' => $validated['lokasi'],
            'tanggal_ditemukan' => $reportDate,
            'status_barang' => WorkflowStatus::FOUND_AVAILABLE,
            'foto_barang' => $fotoPath,
            'lokasi_pengambilan' => trim((string) ($validated['lokasi_pengambilan'] ?? '')) ?: null,
            'alamat_pengambilan' => trim((string) ($validated['alamat_pengambilan'] ?? '')) ?: null,
            'penanggung_jawab_pengambilan' => trim((string) ($validated['penanggung_jawab_pengambilan'] ?? '')) ?: null,
            'kontak_pengambilan' => trim((string) ($validated['kontak_pengambilan'] ?? '')) ?: null,
            'jam_layanan_pengambilan' => trim((string) ($validated['jam_layanan_pengambilan'] ?? '')) ?: null,
            'catatan_pengambilan' => trim((string) ($validated['catatan_pengambilan'] ?? '')) ?: null,
            'tampil_di_home' => true,
            'region_id' => $regionId,
            'status_laporan' => WorkflowStatus::REPORT_APPROVED,
            'verified_by_admin_id' => $adminId,
            'verified_at' => now(),
        ];

        try {
            Barang::create($payload);
        } catch (Throwable $exception) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $exception;
        }
    }

    private function resolveReporter(string $reporterName): ?User
    {
        $normalizedReporter = trim($reporterName);
        if ($normalizedReporter === '') {
            $normalizedReporter = 'Pelapor '.RoleLabels::manager();
        }

        $existingUser = User::query()
            ->where(function ($query) use ($normalizedReporter): void {
                $query->where('nama', $normalizedReporter)
                    ->orWhere('name', $normalizedReporter)
                    ->orWhere('email', $normalizedReporter);
            })
            ->first();

        if ($existingUser) {
            return $existingUser;
        }

        $baseSlug = Str::slug($normalizedReporter);
        if ($baseSlug === '') {
            $baseSlug = 'pelapor-'.Str::slug(RoleLabels::manager());
        }

        $username = $baseSlug;
        $suffix = 1;
        while (User::query()->where('username', $username)->exists()) {
            $username = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        $email = $username.'@sinemu.local';
        while (User::query()->where('email', $email)->exists()) {
            $email = $username.'-'.Str::random(4).'@sinemu.local';
        }

        return User::query()->create([
            'name' => $normalizedReporter,
            'nama' => $normalizedReporter,
            'username' => $username,
            'email' => $email,
            'password' => Str::random(24),
        ]);
    }
}
