<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\OrganizationalUnit;
use App\Models\Official;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat unit kerja default
        $unit = OrganizationalUnit::firstOrCreate(
            ['code' => 'DINAS-01'],
            [
                'name' => 'Dinas Komunikasi dan Informatika',
                'level' => 1,
                'address' => 'Jl. Merdeka No. 1',
                'phone' => '(021) 1234567',
                'is_active' => true,
            ]
        );

        // Buat pejabat PPK
        $ppk = Official::firstOrCreate(
            ['nip' => '198001012005011001'],
            [
                'name' => 'Budi Santoso, S.Kom',
                'jabatan' => 'Pejabat Pembuat Komitmen',
                'organizational_unit_id' => $unit->id,
                'role_type' => 'PPK',
                'is_active' => true,
            ]
        );

        // Buat user admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@pbj.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'organizational_unit_id' => $unit->id,
                'is_active' => true,
            ]
        );

        // Assign role super_admin ke admin
        if (method_exists($admin, 'assignRole')) {
            $admin->assignRole('super_admin');
        }

        $this->command->info('Admin user created: admin@pbj.id / password');
    }
}
