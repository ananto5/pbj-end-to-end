<?php
/**
 * Seed Master Data untuk PBJ End-to-End
 * Run: php database/seed_master.php
 */

$dbPath = __DIR__ . '/database.sqlite';
$pdo = new PDO("sqlite:$dbPath");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "Seeding master data...\n";

// Organizational Units
$pdo->exec("INSERT OR IGNORE INTO organizational_units (code, name, level, is_active) VALUES 
    ('PEMDA', 'Pemerintah Daerah', 1, 1),
    ('DINAS-KOMINFO', 'Dinas Komunikasi dan Informatika', 2, 1),
    ('DINAS-PUPR', 'Dinas Pekerjaan Umum dan Penataan Ruang', 2, 1),
    ('BAGIAN-Umum', 'Bagian Umum dan Kepegawaian', 3, 1)
");

// Procurement Categories
$pdo->exec("INSERT OR IGNORE INTO procurement_categories (code, name, description) VALUES 
    ('BARANG', 'Pengadaan Barang', 'Pengadaan barang habis pakai atau modal'),
    ('KONSTRUKSI', 'Pekerjaan Konstruksi', 'Pekerjaan konstruksi bangunan, jalan, jembatan'),
    ('JASA_LAINNYA', 'Jasa Lainnya', 'Pengadaan jasa selain konsultansi'),
    ('KONSULTANSI', 'Jasa Konsultansi', 'Jasa konsultansi perencanaan, pengawasan')
");

// Procurement Methods
$pdo->exec("INSERT OR IGNORE INTO procurement_methods (code, name, short_name, max_value, min_value) VALUES 
    ('PENGADAAN_LANGSUNG', 'Pengadaan Langsung', 'PL', 200000000, NULL),
    ('E_PURCHASING', 'E-Purchasing', 'EP', NULL, NULL),
    ('TENDER_CEPAT', 'Tender Cepat', 'TC', 500000000, 200000000),
    ('TENDER', 'Tender', 'TD', NULL, 500000000),
    ('SELEKSI', 'Seleksi', 'SE', NULL, 200000000),
    ('PENUNJUKAN_LANGSUNG', 'Penunjukan Langsung', 'PJL', NULL, NULL),
    ('SWAKELOLA', 'Swakelola', 'SW', NULL, NULL)
");

// Officials
$pdo->exec("INSERT OR IGNORE INTO officials (name, nip, jabatan, organizational_unit_id, role_type, is_active) VALUES 
    ('Budi Santoso, S.Kom', '198001012005011001', 'Pejabat Pembuat Komitmen', 2, 'PPK', 1),
    ('Siti Aminah, S.E.', '198505152010012002', 'Pejabat Pengadaan', 2, 'PEJABAT_PENGADAAN', 1),
    ('Ahmad Fauzi, S.T.', '197803202003011003', 'Bendahara Pengeluaran', 4, 'BENDAHARA', 1),
    ('Dewi Lestari, S.Kom', '199001012015012004', 'Anggota Pokja', 2, 'POKJA', 1)
");

// Tax Profiles
$pdo->exec("INSERT OR IGNORE INTO tax_profiles (name, description, is_default, is_active) VALUES 
    ('Default PPN + PPh', 'Profil pajak default: PPN 11% + PPh 22 1.5%', 1, 1)
");
$taxProfileId = $pdo->lastInsertId();
$pdo->exec("INSERT OR IGNORE INTO tax_profile_items (tax_profile_id, tax_type, rate, description, calculation_base) VALUES 
    ($taxProfileId, 'PPN', 11.00, 'PPN 11%', 'DPP'),
    ($taxProfileId, 'PPh22', 1.50, 'PPh 22 Industri 1.5%', 'DPP'),
    ($taxProfileId, 'PPh23', 2.00, 'PPh 23 Jasa 2%', 'DPP')
");

// Document Types
$pdo->exec("INSERT OR IGNORE INTO document_types (code, name, category) VALUES 
    ('RPP', 'Rencana Pengadaan Paket', 'PERSIAPAN'),
    ('HPE', 'Harga Perkiraan Endos', 'PERSIAPAN'),
    ('SURAT_PENGADAAN', 'Surat Pengadaan Langsung', 'PENGADAAN'),
    ('PENAWARAN', 'Surat Penawaran Harga', 'PENGADAAN'),
    ('BA_NEGOSIASI', 'Berita Acara Negosiasi', 'EVALUASI'),
    ('SPK', 'Surat Perintah Kerja', 'KONTRAK'),
    ('KONTRAK', 'Kontrak', 'KONTRAK'),
    ('BAST', 'Berita Acara Serah Terima', 'PELAKSANAAN'),
    ('INVOICE', 'Invoice / Faktur', 'PEMBAYARAN'),
    ('SPP', 'Surat Permintaan Pembayaran', 'PEMBAYARAN'),
    ('SPM', 'Surat Perintah Membayar', 'PEMBAYARAN')
");

// Vendors
$pdo->exec("INSERT OR IGNORE INTO vendors (code, name, company_type, npwp, city, is_active) VALUES 
    ('VDR-0001', 'PT Teknologi Nusantara', 'PT', '01.234.567.8-091.000', 'Jakarta', 1),
    ('VDR-0002', 'CV Maju Bersama', 'CV', '02.345.678.9-082.000', 'Bandung', 1),
    ('VDR-0003', 'UD Sentosa Jaya', 'UD', '03.456.789.0-073.000', 'Surabaya', 1),
    ('VDR-0004', 'PT Konsultan Indonesia', 'PT', '04.567.890.1-064.000', 'Jakarta', 1)
");

echo "Master data seeded successfully!\n";
echo "- 4 Organizational Units\n";
echo "- 4 Procurement Categories\n";
echo "- 7 Procurement Methods\n";
echo "- 4 Officials\n";
echo "- 1 Tax Profile (3 items)\n";
echo "- 11 Document Types\n";
echo "- 4 Vendors\n";
