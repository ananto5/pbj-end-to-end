<?php

namespace Database\Seeders;

use App\Models\ProcurementCategory;
use App\Models\ProcurementMethod;
use App\Models\DocumentType;
use App\Models\TaxProfile;
use App\Models\TaxProfileItem;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCategories();
        $this->seedMethods();
        $this->seedDocumentTypes();
        $this->seedTaxProfiles();
    }

    private function seedCategories(): void
    {
        $categories = [
            ['code' => 'BARANG', 'name' => 'Pengadaan Barang', 'description' => 'Pengadaan barang habis pakai atau modal'],
            ['code' => 'KONSTRUKSI', 'name' => 'Pekerjaan Konstruksi', 'description' => 'Pekerjaan konstruksi bangunan, jalan, jembatan, dll'],
            ['code' => 'JASA_LAINNYA', 'name' => 'Jasa Lainnya', 'description' => 'Pengadaan jasa selain konsultansi'],
            ['code' => 'KONSULTANSI', 'name' => 'Jasa Konsultansi', 'description' => 'Jasa konsultansi untuk perencanaan, pengawasan, dll'],
        ];

        foreach ($categories as $category) {
            ProcurementCategory::firstOrCreate(['code' => $category['code']], $category);
        }
    }

    private function seedMethods(): void
    {
        $methods = [
            ['code' => 'PENGADAAN_LANGSUNG', 'name' => 'Pengadaan Langsung', 'short_name' => 'PL', 'max_value' => 200000000, 'min_value' => null, 'applicable_categories' => [1, 2, 3]],
            ['code' => 'E_PURCHASING', 'name' => 'E-Purchasing', 'short_name' => 'EP', 'max_value' => null, 'min_value' => null, 'applicable_categories' => [1]],
            ['code' => 'TENDER_CEPAT', 'name' => 'Tender Cepat', 'short_name' => 'TC', 'max_value' => 500000000, 'min_value' => 200000000, 'applicable_categories' => [1, 2, 3]],
            ['code' => 'TENDER', 'name' => 'Tender', 'short_name' => 'TD', 'max_value' => null, 'min_value' => 500000000, 'applicable_categories' => [1, 2, 3]],
            ['code' => 'SELEKSI', 'name' => 'Seleksi', 'short_name' => 'SE', 'max_value' => null, 'min_value' => 200000000, 'applicable_categories' => [3, 4]],
            ['code' => 'PENUNJUKAN_LANGSUNG', 'name' => 'Penunjukan Langsung', 'short_name' => 'PJL', 'max_value' => null, 'min_value' => null, 'applicable_categories' => [1, 2, 3, 4]],
            ['code' => 'SWAKELOLA', 'name' => 'Swakelola', 'short_name' => 'SW', 'max_value' => null, 'min_value' => null, 'applicable_categories' => [1, 2, 3, 4]],
        ];

        foreach ($methods as $method) {
            ProcurementMethod::firstOrCreate(['code' => $method['code']], $method);
        }
    }

    private function seedDocumentTypes(): void
    {
        $docTypes = [
            ['code' => 'RPP', 'name' => 'Rencana Pengadaan Paket', 'category' => 'PERSIAPAN'],
            ['code' => 'HPE', 'name' => 'Harga Perkiraan Endos', 'category' => 'PERSIAPAN'],
            ['code' => 'SURAT_PENGADAAN', 'name' => 'Surat Pengadaan Langsung', 'category' => 'PENGADAAN'],
            ['code' => 'PENAWARAN', 'name' => 'Surat Penawaran Harga', 'category' => 'PENGADAAN'],
            ['code' => 'BA_NEGOSIASI', 'name' => 'Berita Acara Negosiasi', 'category' => 'EVALUASI'],
            ['code' => 'BA_EVALUASI', 'name' => 'Berita Acara Evaluasi', 'category' => 'EVALUASI'],
            ['code' => 'SK_PEMENANG', 'name' => 'SK Penetapan Pemenang', 'category' => 'EVALUASI'],
            ['code' => 'SPK', 'name' => 'Surat Perintah Kerja', 'category' => 'KONTRAK'],
            ['code' => 'KONTRAK', 'name' => 'Kontrak', 'category' => 'KONTRAK'],
            ['code' => 'BAST', 'name' => 'Berita Acara Serah Terima', 'category' => 'PELAKSANAAN'],
            ['code' => 'INVOICE', 'name' => 'Invoice / Faktur', 'category' => 'PEMBAYARAN'],
            ['code' => 'SPP', 'name' => 'Surat Permintaan Pembayaran', 'category' => 'PEMBAYARAN'],
            ['code' => 'SPM', 'name' => 'Surat Perintah Membayar', 'category' => 'PEMBAYARAN'],
            ['code' => 'S3P', 'name' => 'Surat Setoran Pajak', 'category' => 'PEMBAYARAN'],
            ['code' => 'JUSTIFIKASI', 'name' => 'Justifikasi Penunjukan Langsung', 'category' => 'PERSIAPAN'],
            ['code' => 'BA_AANWIJZING', 'name' => 'Berita Acara Aanwijzing', 'category' => 'PENGADAAN'],
            ['code' => 'BA_PEMBUKAAN', 'name' => 'Berita Acara Pembukaan Penawaran', 'category' => 'EVALUASI'],
        ];

        foreach ($docTypes as $docType) {
            DocumentType::firstOrCreate(['code' => $docType['code']], $docType);
        }
    }

    private function seedTaxProfiles(): void
    {
        $defaultProfile = TaxProfile::firstOrCreate(
            ['name' => 'Default PPN + PPh'],
            ['description' => 'Profil pajak default: PPN 11% + PPh 22 1.5%', 'is_default' => true]
        );

        $taxItems = [
            ['tax_type' => 'PPN', 'rate' => 11.00, 'description' => 'PPN 11%', 'calculation_base' => 'DPP'],
            ['tax_type' => 'PPh22', 'rate' => 1.50, 'description' => 'PPh 22 Industri 1.5%', 'calculation_base' => 'DPP'],
            ['tax_type' => 'PPh23', 'rate' => 2.00, 'description' => 'PPh 23 Jasa 2%', 'calculation_base' => 'DPP'],
        ];

        foreach ($taxItems as $item) {
            TaxProfileItem::firstOrCreate(
                ['tax_profile_id' => $defaultProfile->id, 'tax_type' => $item['tax_type']],
                array_merge($item, ['tax_profile_id' => $defaultProfile->id])
            );
        }

        $konstruksiProfile = TaxProfile::firstOrCreate(
            ['name' => 'Pajak Jasa Konstruksi'],
            ['description' => 'Profil pajak untuk jasa konstruksi: PPN 11% + PPh 4(2)']
        );

        $konstruksiItems = [
            ['tax_type' => 'PPN', 'rate' => 11.00, 'description' => 'PPN 11%', 'calculation_base' => 'DPP'],
            ['tax_type' => 'PPh42', 'rate' => 2.00, 'description' => 'PPh Final Jasa Konstruksi 2%', 'calculation_base' => 'DPP'],
        ];

        foreach ($konstruksiItems as $item) {
            TaxProfileItem::firstOrCreate(
                ['tax_profile_id' => $konstruksiProfile->id, 'tax_type' => $item['tax_type']],
                array_merge($item, ['tax_profile_id' => $konstruksiProfile->id])
            );
        }
    }
}
