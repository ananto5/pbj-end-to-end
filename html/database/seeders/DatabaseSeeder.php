<?php

namespace Database\Seeders;

use App\Models\ProcurementCategory;
use App\Models\ProcurementMethod;
use App\Models\DocumentType;
use App\Models\TaxProfile;
use App\Models\TaxProfileItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
