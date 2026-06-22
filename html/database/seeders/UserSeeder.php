<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed users dan assign role.
     */
    public function run(): void
    {
        $roleIds = DB::table('roles')->pluck('id', 'slug')->toArray();

        $users = [
            [
                'name'                   => 'Administrator Sistem',
                'email'                  => 'admin@pbj-app.test',
                'password'               => Hash::make('password'),
                'employee_id'            => 'ADM001',
                'position'               => 'System Administrator',
                'organizational_unit_id' => 1,
                'is_active'              => true,
                'roles'                  => ['super-admin'],
            ],
            [
                'name'                   => 'Drs. Heri Supangkat, M.Si',
                'email'                  => 'heri.supangkat@dispendik.contoh.go.id',
                'password'               => Hash::make('password'),
                'employee_id'            => '198001012005011001',
                'position'               => 'Kepala Dinas Pendidikan',
                'organizational_unit_id' => 1,
                'is_active'              => true,
                'roles'                  => ['reviewer'],
            ],
            [
                'name'                   => 'Dra. Ratna Sari, M.Pd',
                'email'                  => 'ratna.sari@dispendik.contoh.go.id',
                'password'               => Hash::make('password'),
                'employee_id'            => '198502152010012002',
                'position'               => 'PPK Bina Sarpras',
                'organizational_unit_id' => 4,
                'is_active'              => true,
                'roles'                  => ['ppk'],
            ],
            [
                'name'                   => 'Dedi Kurniawan, S.Sos',
                'email'                  => 'dedi.kurniawan@dispendik.contoh.go.id',
                'password'               => Hash::make('password'),
                'employee_id'            => '199003202012011003',
                'position'               => 'Pejabat Pengadaan Barang/Jasa',
                'organizational_unit_id' => 6,
                'is_active'              => true,
                'roles'                  => ['pejabat-pengadaan'],
            ],
            [
                'name'                   => 'Rudi Prasetyo, ST',
                'email'                  => 'rudi.prasetyo@dispendik.contoh.go.id',
                'password'               => Hash::make('password'),
                'employee_id'            => '199201302015011006',
                'position'               => 'Pokja Pengadaan Dispendik',
                'organizational_unit_id' => 6,
                'is_active'              => true,
                'roles'                  => ['pokja'],
            ],
            [
                'name'                   => 'Maya Anggraini, SE, Ak',
                'email'                  => 'maya.anggraini@dispendik.contoh.go.id',
                'password'               => Hash::make('password'),
                'employee_id'            => '198807052014012005',
                'position'               => 'Bendahara Pengeluaran',
                'organizational_unit_id' => 4,
                'is_active'              => true,
                'roles'                  => ['bendahara'],
            ],
        ];

        $now = now();
        foreach ($users as $u) {
            $roleSlugs = $u['roles'];
            unset($u['roles']);

            $u['email_verified_at'] = $now;
            $u['created_at'] = $now;
            $u['updated_at'] = $now;

            $userId = DB::table('users')->insertGetId($u);

            // Attach roles
            $pivot = [];
            foreach ($roleSlugs as $slug) {
                if (isset($roleIds[$slug])) {
                    $pivot[] = [
                        'user_id'    => $userId,
                        'role_id'    => $roleIds[$slug],
                        'created_at' => $now,
                    ];
                }
            }
            if (!empty($pivot)) {
                DB::table('role_user')->insert($pivot);
            }
        }
    }
}
