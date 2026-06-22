-- ============================================
-- PBJ End-to-End - Database Schema (SQLite)
-- ============================================
-- Jalankan: sqlite3 pbj.db < database/schema.sql
-- Atau import via phpMyAdmin / MySQL Workbench

-- Master Data Tables
-- ==================

CREATE TABLE IF NOT EXISTS organizational_units (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    parent_id INTEGER NULL REFERENCES organizational_units(id) ON DELETE SET NULL,
    level INTEGER DEFAULT 1,
    address TEXT NULL,
    phone VARCHAR(20) NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS procurement_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS procurement_methods (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    short_name VARCHAR(10) NOT NULL,
    description TEXT NULL,
    max_value DECIMAL(15,2) NULL,
    min_value DECIMAL(15,2) NULL,
    applicable_categories TEXT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS officials (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    nip VARCHAR(50) NULL,
    jabatan VARCHAR(255) NOT NULL,
    organizational_unit_id INTEGER NOT NULL REFERENCES organizational_units(id) ON DELETE CASCADE,
    role_type VARCHAR(50) NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS vendors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(50) UNIQUE,
    name VARCHAR(255) NOT NULL,
    company_type VARCHAR(20) NOT NULL,
    npwp VARCHAR(50) NULL,
    address TEXT NULL,
    province VARCHAR(100) NULL,
    city VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(255) NULL,
    director_name VARCHAR(255) NULL,
    bank_name VARCHAR(100) NULL,
    bank_account_number VARCHAR(50) NULL,
    bank_account_name VARCHAR(255) NULL,
    is_blacklisted BOOLEAN DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0,
    notes TEXT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tax_profiles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    is_default BOOLEAN DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tax_profile_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tax_profile_id INTEGER NOT NULL REFERENCES tax_profiles(id) ON DELETE CASCADE,
    tax_type VARCHAR(10) NOT NULL,
    rate DECIMAL(5,2) NOT NULL,
    description VARCHAR(255) NULL,
    calculation_base VARCHAR(10) DEFAULT 'DPP',
    is_active BOOLEAN DEFAULT 1
);

CREATE TABLE IF NOT EXISTS document_types (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    category VARCHAR(50) NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Transaction Tables
-- ==================

CREATE TABLE IF NOT EXISTS procurement_packages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kode VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    procurement_category_id INTEGER NOT NULL REFERENCES procurement_categories(id) ON DELETE CASCADE,
    procurement_method_id INTEGER NOT NULL REFERENCES procurement_methods(id) ON DELETE CASCADE,
    organizational_unit_id INTEGER NOT NULL REFERENCES organizational_units(id) ON DELETE CASCADE,
    pagu_amount DECIMAL(15,2) DEFAULT 0,
    estimated_amount DECIMAL(15,2) NULL,
    final_amount DECIMAL(15,2) NULL,
    is_tax_included BOOLEAN DEFAULT 0,
    ppk_official_id INTEGER NOT NULL REFERENCES officials(id) ON DELETE CASCADE,
    pejabat_pengadaan_official_id INTEGER NULL REFERENCES officials(id) ON DELETE SET NULL,
    planned_start_date DATE NULL,
    planned_end_date DATE NULL,
    actual_start_date DATE NULL,
    actual_end_date DATE NULL,
    status VARCHAR(50) DEFAULT 'DRAFT',
    current_workflow_step VARCHAR(100) NULL,
    workflow_progress INTEGER DEFAULT 0,
    compliance_status VARCHAR(20) DEFAULT 'PASS',
    compliance_notes TEXT NULL,
    fiscal_year INTEGER NOT NULL,
    notes TEXT NULL,
    cancellation_reason TEXT NULL,
    created_by INTEGER NULL,
    approved_by INTEGER NULL,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS package_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    item_number INTEGER DEFAULT 1,
    name VARCHAR(255) NOT NULL,
    specification TEXT NULL,
    quantity DECIMAL(12,2) DEFAULT 1,
    unit VARCHAR(50) DEFAULT 'unit',
    unit_price DECIMAL(15,2) DEFAULT 0,
    total_price DECIMAL(15,2) DEFAULT 0,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS package_vendors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    vendor_id INTEGER NOT NULL REFERENCES vendors(id) ON DELETE CASCADE,
    invitation_sent_at TIMESTAMP NULL,
    invitation_method VARCHAR(20) NULL,
    is_participating BOOLEAN DEFAULT 1,
    is_winner BOOLEAN DEFAULT 0,
    winner_sequence INTEGER NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(package_id, vendor_id)
);

CREATE TABLE IF NOT EXISTS workflow_definitions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    procurement_method_id INTEGER NOT NULL REFERENCES procurement_methods(id) ON DELETE CASCADE,
    name VARCHAR(255) NOT NULL,
    version VARCHAR(20) DEFAULT '1.0',
    description TEXT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS workflow_step_definitions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    workflow_definition_id INTEGER NOT NULL REFERENCES workflow_definitions(id) ON DELETE CASCADE,
    sequence INTEGER NOT NULL,
    code VARCHAR(100) NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    assignee_role VARCHAR(50) NOT NULL,
    max_days INTEGER NULL,
    checklist TEXT NULL,
    required_documents TEXT NULL,
    is_skippable BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(workflow_definition_id, sequence)
);

CREATE TABLE IF NOT EXISTS package_workflow_instances (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    workflow_definition_id INTEGER NOT NULL REFERENCES workflow_definitions(id) ON DELETE CASCADE,
    current_step_sequence INTEGER DEFAULT 0,
    current_step_code VARCHAR(100) NULL,
    status VARCHAR(20) DEFAULT 'ACTIVE',
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS package_step_instances (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    workflow_step_definition_id INTEGER NOT NULL REFERENCES workflow_step_definitions(id) ON DELETE CASCADE,
    package_workflow_instance_id INTEGER NOT NULL REFERENCES package_workflow_instances(id) ON DELETE CASCADE,
    sequence INTEGER NOT NULL,
    code VARCHAR(100) NOT NULL,
    name VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'LOCKED',
    assigned_to INTEGER NULL,
    checklist_completed TEXT NULL,
    checklist_status VARCHAR(20) DEFAULT 'NOT_STARTED',
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    due_date TIMESTAMP NULL,
    skipped_reason TEXT NULL,
    skipped_by INTEGER NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contracts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    vendor_id INTEGER NOT NULL REFERENCES vendors(id) ON DELETE CASCADE,
    contract_number VARCHAR(100) UNIQUE NOT NULL,
    contract_date DATE NOT NULL,
    contract_type VARCHAR(20) DEFAULT 'SPK',
    contract_value DECIMAL(15,2) DEFAULT 0,
    is_tax_included BOOLEAN DEFAULT 0,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    actual_end_date DATE NULL,
    scope_of_work TEXT NULL,
    payment_terms TEXT NULL,
    penalty_terms TEXT NULL,
    warranty_terms TEXT NULL,
    guarantee_amount DECIMAL(15,2) NULL,
    guarantee_file_path VARCHAR(500) NULL,
    status VARCHAR(20) DEFAULT 'DRAFT',
    contract_file_path VARCHAR(500) NULL,
    signed_by_ppk INTEGER NULL REFERENCES officials(id) ON DELETE SET NULL,
    signed_by_vendor INTEGER NULL,
    signed_at TIMESTAMP NULL,
    created_by INTEGER NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS bast (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    contract_id INTEGER NOT NULL REFERENCES contracts(id) ON DELETE CASCADE,
    bast_number VARCHAR(100) UNIQUE NOT NULL,
    bast_type VARCHAR(20) DEFAULT 'BARANG',
    bast_date DATE NOT NULL,
    description TEXT NULL,
    quantity_received DECIMAL(12,2) NULL,
    unit VARCHAR(50) NULL,
    inspection_result VARCHAR(20) DEFAULT 'ACCEPTED',
    inspection_notes TEXT NULL,
    signed_by_ppk INTEGER NULL REFERENCES officials(id) ON DELETE SET NULL,
    signed_by_vendor INTEGER NULL,
    signed_by_inspector INTEGER NULL REFERENCES officials(id) ON DELETE SET NULL,
    signed_at TIMESTAMP NULL,
    bast_file_path VARCHAR(500) NULL,
    status VARCHAR(20) DEFAULT 'DRAFT',
    created_by INTEGER NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS package_tax_calculations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    contract_id INTEGER NULL REFERENCES contracts(id) ON DELETE SET NULL,
    payment_id INTEGER NULL REFERENCES payments(id) ON DELETE SET NULL,
    tax_profile_id INTEGER NOT NULL REFERENCES tax_profiles(id) ON DELETE CASCADE,
    bruto_amount DECIMAL(15,2) DEFAULT 0,
    is_tax_included BOOLEAN DEFAULT 0,
    dpp_amount DECIMAL(15,2) DEFAULT 0,
    ppn_amount DECIMAL(15,2) DEFAULT 0,
    pph21_amount DECIMAL(15,2) DEFAULT 0,
    pph22_amount DECIMAL(15,2) DEFAULT 0,
    pph23_amount DECIMAL(15,2) DEFAULT 0,
    pph42_amount DECIMAL(15,2) DEFAULT 0,
    total_tax DECIMAL(15,2) DEFAULT 0,
    netto_amount DECIMAL(15,2) DEFAULT 0,
    calculation_detail TEXT NULL,
    status VARCHAR(20) DEFAULT 'DRAFT',
    calculated_at TIMESTAMP NULL,
    confirmed_by INTEGER NULL,
    confirmed_at TIMESTAMP NULL,
    created_by INTEGER NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    contract_id INTEGER NOT NULL REFERENCES contracts(id) ON DELETE CASCADE,
    bast_id INTEGER NULL REFERENCES bast(id) ON DELETE SET NULL,
    payment_number VARCHAR(100) UNIQUE NOT NULL,
    payment_term INTEGER DEFAULT 1,
    bruto_amount DECIMAL(15,2) DEFAULT 0,
    ppn_amount DECIMAL(15,2) DEFAULT 0,
    pph21_amount DECIMAL(15,2) DEFAULT 0,
    pph22_amount DECIMAL(15,2) DEFAULT 0,
    pph23_amount DECIMAL(15,2) DEFAULT 0,
    pph42_amount DECIMAL(15,2) DEFAULT 0,
    total_pph DECIMAL(15,2) DEFAULT 0,
    other_deduction DECIMAL(15,2) DEFAULT 0,
    netto_amount DECIMAL(15,2) DEFAULT 0,
    invoice_number VARCHAR(100) NULL,
    invoice_date DATE NULL,
    invoice_file_path VARCHAR(500) NULL,
    spp_file_path VARCHAR(500) NULL,
    spm_file_path VARCHAR(500) NULL,
    s3p_file_path VARCHAR(500) NULL,
    payment_date DATE NULL,
    payment_method VARCHAR(20) DEFAULT 'TRANSFER',
    bank_reference VARCHAR(100) NULL,
    proof_of_payment_path VARCHAR(500) NULL,
    status VARCHAR(20) DEFAULT 'DRAFT',
    approved_by INTEGER NULL REFERENCES officials(id) ON DELETE SET NULL,
    approved_at TIMESTAMP NULL,
    paid_at TIMESTAMP NULL,
    notes TEXT NULL,
    created_by INTEGER NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS document_templates (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    document_type_id INTEGER NOT NULL REFERENCES document_types(id) ON DELETE CASCADE,
    procurement_method_id INTEGER NULL REFERENCES procurement_methods(id) ON DELETE SET NULL,
    workflow_step_code VARCHAR(100) NULL,
    html_content TEXT NULL,
    template_format VARCHAR(20) DEFAULT 'HTML',
    placeholder_schema TEXT NULL,
    version VARCHAR(20) DEFAULT '1.0',
    is_active BOOLEAN DEFAULT 1,
    created_by INTEGER NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS package_documents (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    package_id INTEGER NOT NULL REFERENCES procurement_packages(id) ON DELETE CASCADE,
    document_template_id INTEGER NULL REFERENCES document_templates(id) ON DELETE SET NULL,
    document_type_id INTEGER NOT NULL REFERENCES document_types(id) ON DELETE CASCADE,
    package_step_instance_id INTEGER NULL REFERENCES package_step_instances(id) ON DELETE SET NULL,
    version INTEGER DEFAULT 1,
    file_path VARCHAR(500) NULL,
    file_name VARCHAR(255) NULL,
    file_size INTEGER NULL,
    mime_type VARCHAR(100) NULL,
    status VARCHAR(20) DEFAULT 'DRAFT',
    generated_data TEXT NULL,
    generated_at TIMESTAMP NULL,
    reviewed_by INTEGER NULL,
    reviewed_at TIMESTAMP NULL,
    review_notes TEXT NULL,
    created_by INTEGER NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS activity_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NULL,
    package_id INTEGER NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(100) NOT NULL,
    entity_id INTEGER NOT NULL,
    description TEXT NULL,
    old_values TEXT NULL,
    new_values TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    organizational_unit_id INTEGER NULL REFERENCES organizational_units(id) ON DELETE SET NULL,
    official_id INTEGER NULL REFERENCES officials(id) ON DELETE SET NULL,
    is_active BOOLEAN DEFAULT 1,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Indexes
CREATE INDEX idx_packages_status ON procurement_packages(status);
CREATE INDEX idx_packages_method ON procurement_packages(procurement_method_id);
CREATE INDEX idx_packages_unit ON procurement_packages(organizational_unit_id);
CREATE INDEX idx_contracts_status ON contracts(status);
CREATE INDEX idx_payments_status ON payments(status);
CREATE INDEX idx_payments_contract ON payments(contract_id);
CREATE INDEX idx_activity_logs_package ON activity_logs(package_id);
CREATE INDEX idx_vendors_npwp ON vendors(npwp);
