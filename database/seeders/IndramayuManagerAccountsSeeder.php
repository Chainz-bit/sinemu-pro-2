<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Models\Wilayah;
use App\Support\IndramayuDistricts;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class IndramayuManagerAccountsSeeder extends Seeder
{
    private const DEFAULT_PASSWORD = '12345678';

    public function run(): void
    {
        $this->call(WilayahSeeder::class);

        $superAdminId = SuperAdmin::query()->value('id');
        $passwordHash = Hash::make(self::DEFAULT_PASSWORD);

        foreach (IndramayuDistricts::names() as $index => $district) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $district) ?? '');
            $username = $slug;
            $email = $slug.'@gmail.com';

            $wilayahData = IndramayuDistricts::wilayahItem($district);
            $wilayah = Wilayah::query()->firstOrCreate(
                ['nama_wilayah' => $wilayahData['nama_wilayah']],
                [
                    'lat' => $wilayahData['lat'],
                    'lng' => $wilayahData['lng'],
                ]
            );

            $existingAdmin = $this->findExistingDistrictAdmin($wilayah, $district, $username, $email);

            $this->releaseTrashedConflicts($username, $email, $existingAdmin?->id);

            if ($existingAdmin) {
                $existingAdmin->update([
                    'region_id' => $wilayah->id,
                    'kecamatan' => $district,
                    'username' => $username,
                    'email' => $email,
                    'password' => $passwordHash,
                    'status_verifikasi' => Admin::STATUS_ACTIVE,
                    'verified_at' => $existingAdmin->verified_at ?? now(),
                    'alasan_penolakan' => null,
                    'instansi' => trim((string) $existingAdmin->instansi) !== ''
                        ? $existingAdmin->instansi
                        : 'Kecamatan '.$district,
                    'alamat_lengkap' => trim((string) $existingAdmin->alamat_lengkap) !== ''
                        ? $existingAdmin->alamat_lengkap
                        : 'Kantor Kecamatan '.$district.', Kabupaten Indramayu, Jawa Barat',
                    'pickup_address' => trim((string) $existingAdmin->pickup_address) !== ''
                        ? $existingAdmin->pickup_address
                        : 'Kantor Kecamatan '.$district.', Kabupaten Indramayu',
                    'pickup_lat' => $existingAdmin->pickup_lat ?? $wilayah->lat,
                    'pickup_lng' => $existingAdmin->pickup_lng ?? $wilayah->lng,
                ]);

                continue;
            }

            $phone = $this->generateUniquePhone($index);

            Admin::query()->create([
                'super_admin_id' => $superAdminId,
                'region_id' => $wilayah->id,
                'nama' => 'Pengelola Kecamatan '.$district,
                'email' => $email,
                'nomor_telepon' => $phone,
                'username' => $username,
                'password' => $passwordHash,
                'instansi' => 'Kecamatan '.$district,
                'kecamatan' => $district,
                'alamat_lengkap' => 'Kantor Kecamatan '.$district.', Kabupaten Indramayu, Jawa Barat',
                'pickup_address' => 'Kantor Kecamatan '.$district.', Kabupaten Indramayu',
                'pickup_lat' => $wilayah->lat,
                'pickup_lng' => $wilayah->lng,
                'status_verifikasi' => Admin::STATUS_ACTIVE,
                'verified_at' => now(),
            ]);
        }

        $this->seedDemoUser($passwordHash);
    }

    private function findExistingDistrictAdmin(
        Wilayah $wilayah,
        string $district,
        string $username,
        string $email
    ): ?Admin {
        $byRegion = Admin::query()
            ->where('region_id', $wilayah->id)
            ->orderBy('id')
            ->first();

        if ($byRegion) {
            return $byRegion;
        }

        $candidates = [
            strtolower($district),
            strtolower('Kecamatan '.$district),
            strtolower($district === 'Indramayu' ? 'Indramayu Kota' : $district),
        ];

        $byDistrict = Admin::query()
            ->whereRaw('LOWER(TRIM(COALESCE(kecamatan, ""))) IN (?, ?, ?)', $candidates)
            ->orderBy('id')
            ->first();

        if ($byDistrict) {
            return $byDistrict;
        }

        return Admin::query()
            ->where('username', $username)
            ->orWhere('email', $email)
            ->orderBy('id')
            ->first();
    }

    private function releaseTrashedConflicts(string $username, string $email, ?int $excludeId): void
    {
        $trashed = Admin::onlyTrashed()
            ->where(function ($query) use ($username, $email): void {
                $query->where('username', $username)
                    ->orWhere('email', $email);
            })
            ->when($excludeId !== null, static fn ($query) => $query->where('id', '!=', $excludeId))
            ->get();

        foreach ($trashed as $record) {
            $suffix = '-archived-'.$record->id;
            $updates = [];

            if (strtolower((string) $record->username) === $username) {
                $updates['username'] = $record->username.$suffix;
            }

            if (strtolower((string) $record->email) === $email) {
                $updates['email'] = 'archived-'.$record->id.'-'.$record->email;
            }

            if ($updates !== []) {
                $record->forceFill($updates)->save();
            }
        }
    }

    private function generateUniquePhone(int $index): string
    {
        $number = $index + 1001;

        do {
            $phone = '08517438'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
            $exists = Admin::withTrashed()->where('nomor_telepon', $phone)->exists();
            $number++;
        } while ($exists);

        return $phone;
    }

    private function seedDemoUser(string $passwordHash): void
    {
        $user = User::query()
            ->where('email', 'user@gmail.com')
            ->orWhere('username', 'user')
            ->orderBy('id')
            ->first();

        if ($user) {
            $user->forceFill([
                'name' => trim((string) $user->name) !== '' ? $user->name : 'Pengguna SiNemu',
                'nama' => trim((string) ($user->getAttributes()['nama'] ?? '')) !== '' ? $user->getAttributes()['nama'] : 'Pengguna SiNemu',
                'username' => 'user',
                'email' => 'user@gmail.com',
                'nomor_telepon' => trim((string) ($user->nomor_telepon ?? '')) !== '' ? $user->nomor_telepon : '085174386642',
                'password' => $passwordHash,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            return;
        }

        User::query()->create([
            'name' => 'Pengguna SiNemu',
            'nama' => 'Pengguna SiNemu',
            'username' => 'user',
            'email' => 'user@gmail.com',
            'nomor_telepon' => '085174386642',
            'password' => $passwordHash,
            'email_verified_at' => now(),
        ]);
    }
}
