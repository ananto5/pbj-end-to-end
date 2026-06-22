<?php

namespace Database\Seeders;

use App\Models\OrganizationalUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationalUnitSeeder extends Seeder
{
    /**
     * Seed organizational units (unit kerja / instansi).
     *
     * Struktur 3 level:
     *   Level 0 = Instansi (contoh: Dinas Pendidikan)
     *   Level 1 = Unit / Bagian
     *   Level 2 = Sub Unit / Seksi
     */
    public function run(): void
    {
        $units = [
            // Level 0 — Instansi
            [
                'code'       => 'DISPENDIK',
                'name'       => 'Dinas Pendidikan Kabupaten Contoh',
                'short_name' => 'Dispendik',
                'address'    => 'Jl. Pendidikan No. 1, Kota Contoh',
                'phone'      => '021-1234567',
                'email'      => 'info@dispendik.contoh.go.id',
                'website'    => 'https://dispendik.contoh.go.id',
                'parent_id'  => null,
                'level'      => 0,
                'is_active'  => true,
            ],
            [
                'code'       => 'DINKES',
                'name'       => 'Dinas Kesehatan Kabupaten Contoh',
                'short_name' => 'Dinkes',
                'address'    => 'Jl. Kesehatan No. 10, Kota Contoh',
                'phone'      => '021-7654321',
                'email'      => 'info@dinkes.contoh.go.id',
                'website'    => 'https://dinkes.contoh.go.id',
                'parent_id'  => null,
                'level'      => 0,
                'is_active'  => true,
            ],
            [
                'code'       => 'DINPU',
                'name'       => 'Dinas Pekerjaan Umum Kabupaten Contoh',
                'short_name' => 'DinPU',
                'address'    => 'Jl. Pembangunan No. 5, Kota Contoh',
                'phone'      => '021-9876543',
                'email'      => 'info@dinpu.contoh.go.id',
                'website'    => 'https://dinpu.contoh.go.id',
                'parent_id'  => null,
                'level'      => 0,
                'is_active'  => true,
            ],

            // Level 1 — Unit / Bagian (child DISPENDIK)
            [
                'code'       => 'DISPENDIK-BSD',
                'name'       => 'Bina Sarana dan Prasarana',
                'short_name' => 'Bina Sarpras',
                'address'    => null,
                'phone'      => null,
                'email'      => 'sarpras@dispendik.contoh.go.id',
                'website'    => null,
                'parent_id'  => 1,
                'level'      => 1,
                'is_active'  => true,
            ],
            [
                'code'       => 'DISPENDIK-KUR',
                'name'       => 'Bidang Kurikulum',
                'short_name' => 'Kurikulum',
                'address'    => null,
                'phone'      => null,
                'email'      => 'kurikulum@dispendik.contoh.go.id',
                'website'    => null,
                'parent_id'  => 1,
                'level'      => 1,
                'is_active'  => true,
            ],

            // Level 2 — Sub Unit / Seksi (child DISPENDIK-BSD)
            [
                'code'       => 'DISPENDIK-BSD-PENG',
                'name'       => 'Seksi Pengadaan Sarana',
                'short_name' => 'Pengadaan Sarpras',
                'address'    => null,
                'phone'      => null,
                'email'      => 'pengadaan.sarpras@dispendik.contoh.go.id',
                'website'    => null,
                'parent_id'  => 4,
                'level'      => 2,
                'is_active'  => true,
            ],

            // Level 1 — Unit DINKES
            [
                'code'       => 'DINKES-UPF',
                'name'       => 'UPTD Puskesmas',
                'short_name' => 'UPTD Puskesmas',
                'address'    => null,
                'phone'      => null,
                'email'      => 'puskesmas@dinkes.contoh.go.id',
                'website'    => null,
                'parent_id'  => 2,
                'level'      => 1,
                'is_active'  => true,
            ],

            // Level 1 — Unit DINPU
            [
                'code'       => 'DINPU-BINA',
                'name'       => 'Bina Marga',
                'short_name' => 'Bina Marga',
                'address'    => null,
                'phone'      => null,
                'email'      => 'binamarga@dinpu.contoh.go.id',
                'website'    => null,
                'parent_id'  => 3,
                'level'      => 1,
                'is_active'  => true,
            ],
            [
                'code'       => 'DINPU-SDA',
                'name'       => 'Sumber Daya Air',
                'short_name' => 'SDA',
                'address'    => null,
                'phone'      => null,
                'email'      => 'sda@dinpu.contoh.go.id',
                'website'    => null,
                'parent_id'  => 3,
                'level'      => 1,
                'is_active'  => true,
            ],
        ];

        DB::table('organizational_units')->insert(
            array_map(fn (array $unit) => array_merge($unit, [
                'created_at' => now(),
                'updated_at' => now(),
            ]), $units)
        );
    }
}
