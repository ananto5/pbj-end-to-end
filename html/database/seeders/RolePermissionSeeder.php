<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed Roles dan Permissions untuk RBAC.
     *
     * Modules: packages, vendors, contracts, reports, settings, users
     * Roles: Super Admin, PPK, Pejabat Pengadaan, POKJA, Bendahara, Reviewer
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('permissions')->truncate();
        DB::table('roles')->truncate();
        DB::table('permission_role')->truncate();
        DB::table('role_user')->truncate();

        Schema::enableForeignKeyConstraints();

        // ── Permissions ──────────────────────────────────────────────
        $permissions = [
            // Packages
            ['name' => 'View Packages',          'slug' => 'packages.view',         'module' => 'packages', 'description' => 'Melihat daftar & detail paket' ],
            ['name' => 'Create Package',         'slug' => 'packages.create',       'module' => 'packages', 'description' => 'Membuat paket pengadaan baru'],
            ['name' => 'Update Package',         'slug' => 'packages.update',       'module' => 'packages', 'description' => 'Mengubah data paket'],
            ['name' => 'Delete Package',         'slug' => 'packages.delete',       'module' => 'packages', 'description' => 'Menghapus paket'],
            ['name' => 'Submit Package',         'slug' => 'packages.submit',       'module' => 'packages', 'description' => 'Submit paket untuk approval'],
            ['name' => 'Approve Package',        'slug' => 'packages.approve',      'module' => 'packages', 'description' => 'Menyetujui/menolak paket'],
            ['name' => 'Manage Workflow',        'slug' => 'packages.workflow',     'module' => 'packages', 'description' => 'Mengelola workflow paket'],
            ['name' => 'Check Compliance',       'slug' => 'packages.compliance',   'module' => 'packages', 'description' => 'Cek kepatuhan paket'],

            // Vendors
            ['name' => 'View Vendors',           'slug' => 'vendors.view',          'module' => 'vendors',  'description' => 'Melihat daftar vendor'],
            ['name' => 'Create Vendor',          'slug' => 'vendors.create',        'module' => 'vendors',  'description' => 'Menambahkan vendor baru'],
            ['name' => 'Update Vendor',          'slug' => 'vendors.update',        'module' => 'vendors',  'description' => 'Mengubah data vendor'],
            ['name' => 'Delete Vendor',          'slug' => 'vendors.delete',        'module' => 'vendors',  'description' => 'Menghapus vendor'],
            ['name' => 'Evaluate Vendor',        'slug' => 'vendors.evaluate',      'module' => 'vendors',  'description' => 'Mengevaluasi vendor'],

            // Contracts
            ['name' => 'View Contracts',         'slug' => 'contracts.view',        'module' => 'contracts','description' => 'Melihat kontrak'],
            ['name' => 'Create Contract',        'slug' => 'contracts.create',      'module' => 'contracts','description' => 'Membuat kontrak'],
            ['name' => 'Update Contract',        'slug' => 'contracts.update',      'module' => 'contracts','description' => 'Mengubah kontrak'],
            ['name' => 'Terminate Contract',     'slug' => 'contracts.terminate',   'module' => 'contracts','description' => 'Menghentikan kontrak'],
            ['name' => 'View Payments',          'slug' => 'contracts.payments',    'module' => 'contracts','description' => 'Melihat pembayaran'],

            // Reports
            ['name' => 'View Summary Report',    'slug' => 'reports.summary',       'module' => 'reports',   'description' => 'Laporan ringkasan'],
            ['name' => 'View Compliance Report', 'slug' => 'reports.compliance',    'module' => 'reports',   'description' => 'Laporan kepatuhan'],
            ['name' => 'View Financial Report',  'slug' => 'reports.financial',     'module' => 'reports',   'description' => 'Laporan keuangan'],
            ['name' => 'View Audit Trail',       'slug' => 'reports.audit',         'module' => 'reports',   'description' => 'Log aktivitas'],
            ['name' => 'Export Reports',         'slug' => 'reports.export',        'module' => 'reports',   'description' => 'Ekspor laporan'],

            // Settings
            ['name' => 'Manage Document Types',  'slug' => 'settings.doc-types',    'module' => 'settings', 'description' => 'Kelola tipe dokumen'],
            ['name' => 'Manage Procurement Methods', 'slug' => 'settings.methods',  'module' => 'settings', 'description' => 'Kelola metode pengadaan'],
            ['name' => 'Manage Categories',      'slug' => 'settings.categories',   'module' => 'settings', 'description' => 'Kelola kategori'],
            ['name' => 'Manage Workflow Definitions', 'slug' => 'settings.workflows','module'=> 'settings', 'description' => 'Kelola definisi workflow'],
            ['name' => 'Manage Budget Sources',  'slug' => 'settings.budgets',     'module' => 'settings', 'description' => 'Kelola sumber anggaran'],

            // Users & Roles
            ['name' => 'Manage Users',           'slug' => 'users.manage',          'module' => 'users',    'description' => 'Kelola pengguna'],
            ['name' => 'Manage Roles',           'slug' => 'users.roles',           'module' => 'users',    'description' => 'Kelola roles & permissions'],
        ];

        $now = now();
        $permissionModels = [];
        foreach ($permissions as $p) {
            $permissionModels[] = array_merge($p, [
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        DB::table('permissions')->insert($permissionModels);

        // Collect permission IDs keyed by slug
        $permIds = DB::table('permissions')
            ->pluck('id', 'slug')
            ->toArray();

        // ── Roles ────────────────────────────────────────────────────
        $roles = [
            [
                'name'        => 'Super Admin',
                'slug'        => 'super-admin',
                'description' => 'Akses penuh ke seluruh modul dan pengaturan sistem',
            ],
            [
                'name'        => 'PPK',
                'slug'        => 'ppk',
                'description' => 'Pe Pembuat Komitmen — membuat & mengajukan paket pengadaan',
            ],
            [
                'name'        => 'Pejabat Pengadaan',
                'slug'        => 'pejabat-pengadaan',
                'description' => 'Pejabat yang melaksanakan proses pengadaan',
            ],
            [
                'name'        => 'POKJA',
                'slug'        => 'pokja',
                'description' => 'Panitia/Pokja Pengadaan — evaluasi & rekomendasi',
            ],
            [
                'name'        => 'Bendahara',
                'slug'        => 'bendahara',
                'description' => 'Bendahara — verifikasi pembayaran & keuangan',
            ],
            [
                'name'        => 'Reviewer',
                'slug'        => 'reviewer',
                'description' => 'Reviewer — tinjau kepatuhan dan dokumen',
            ],
        ];

        $roleMap = []; // slug => id
        foreach ($roles as $r) {
            $roleMap[$r['slug']] = DB::table('roles')->insertGetId(array_merge($r, [
                'is_active'  => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        // ── Role ↔ Permission mapping ───────────────────────────────
        $rolePermissions = [
            'super-admin'       => array_values($permIds), // semua permission
            'ppk'               => [
                'packages.view','packages.create','packages.update','packages.submit',
                'vendors.view','vendors.create',
                'contracts.view','contracts.create',
                'reports.summary','reports.export',
            ],
            'pejabat-pengadaan' => [
                'packages.view','packages.update','packages.workflow',
                'vendors.view','vendors.update','vendors.evaluate',
                'contracts.view','contracts.create','contracts.update',
                'reports.summary','reports.compliance',
            ],
            'pokja'             => [
                'packages.view','packages.update','packages.approve','packages.compliance',
                'vendors.view','vendors.evaluate',
                'contracts.view',
                'reports.summary','reports.compliance','reports.audit',
            ],
            'bendahara'         => [
                'packages.view',
                'contracts.view','contracts.update','contracts.payments',
                'reports.summary','reports.financial','reports.export',
            ],
            'reviewer'          => [
                'packages.view','packages.compliance','packages.workflow',
                'vendors.view',
                'contracts.view',
                'reports.summary','reports.compliance','reports.audit','reports.export',
            ],
        ];

        foreach ($rolePermissions as $roleSlug => $permSlugs) {
            $pivot = [];
            foreach ($permSlugs as $ps) {
                if (isset($permIds[$ps])) {
                    $pivot[] = [
                        'role_id'       => $roleMap[$roleSlug],
                        'permission_id' => $permIds[$ps],
                    ];
                }
            }
            if (!empty($pivot)) {
                DB::table('permission_role')->insert($pivot);
            }
        }
    }
}
