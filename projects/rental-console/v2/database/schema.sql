CREATE DATABASE IF NOT EXISTS rental_console CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rental_console;

CREATE TABLE roles (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 role_key VARCHAR(30) NOT NULL UNIQUE,
 role_name VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 role_id BIGINT UNSIGNED NOT NULL,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 email VARCHAR(150) NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 last_login_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_users_role FOREIGN KEY(role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE customers (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_code VARCHAR(30) NOT NULL UNIQUE,
 full_name VARCHAR(120) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 email VARCHAR(150) NULL,
 address TEXT NULL,
 identity_type ENUM('KTP','SIM','PASSPORT') NOT NULL DEFAULT 'KTP',
 identity_number_encrypted VARBINARY(512) NULL,
 identity_photo_path VARCHAR(255) NOT NULL,
 identity_photo_mime VARCHAR(80) NOT NULL,
 identity_photo_size INT UNSIGNED NOT NULL,
 identity_verified_by BIGINT UNSIGNED NULL,
 identity_verified_at DATETIME NULL,
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_customer_verifier FOREIGN KEY(identity_verified_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE console_types (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 type_name VARCHAR(80) NOT NULL UNIQUE,
 brand VARCHAR(60) NOT NULL,
 model VARCHAR(100) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE console_units (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 console_type_id BIGINT UNSIGNED NOT NULL,
 asset_code VARCHAR(40) NOT NULL UNIQUE,
 serial_number VARCHAR(120) NULL UNIQUE,
 condition_status ENUM('excellent','good','fair','maintenance','damaged') NOT NULL DEFAULT 'good',
 availability_status ENUM('available','rented','maintenance','inactive') NOT NULL DEFAULT 'available',
 purchase_date DATE NULL,
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_unit_type FOREIGN KEY(console_type_id) REFERENCES console_types(id)
) ENGINE=InnoDB;

CREATE TABLE rate_cards (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 console_type_id BIGINT UNSIGNED NOT NULL,
 hourly_rate DECIMAL(12,2) NOT NULL DEFAULT 0,
 daily_rate DECIMAL(12,2) NOT NULL DEFAULT 0,
 late_hourly_rate DECIMAL(12,2) NOT NULL DEFAULT 0,
 deposit_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
 effective_from DATE NOT NULL,
 effective_until DATE NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 CONSTRAINT fk_rate_type FOREIGN KEY(console_type_id) REFERENCES console_types(id),
 INDEX idx_rate_active(console_type_id,is_active,effective_from,effective_until)
) ENGINE=InnoDB;

CREATE TABLE rentals (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 rental_code VARCHAR(40) NOT NULL UNIQUE,
 customer_id BIGINT UNSIGNED NOT NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 started_at DATETIME NOT NULL,
 due_at DATETIME NOT NULL,
 returned_at DATETIME NULL,
 rental_status ENUM('reserved','active','returned','cancelled','overdue') NOT NULL DEFAULT 'active',
 subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
 discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
 deposit_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
 late_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
 grand_total DECIMAL(12,2) NOT NULL DEFAULT 0,
 amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0,
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_rental_customer FOREIGN KEY(customer_id) REFERENCES customers(id),
 CONSTRAINT fk_rental_creator FOREIGN KEY(created_by) REFERENCES users(id),
 INDEX idx_rental_period(rental_status,started_at,due_at),
 INDEX idx_rental_customer(customer_id,created_at)
) ENGINE=InnoDB;

CREATE TABLE rental_items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 rental_id BIGINT UNSIGNED NOT NULL,
 console_unit_id BIGINT UNSIGNED NOT NULL,
 rate_card_id BIGINT UNSIGNED NOT NULL,
 billing_unit ENUM('hour','day') NOT NULL,
 quantity DECIMAL(8,2) NOT NULL,
 unit_rate DECIMAL(12,2) NOT NULL,
 line_total DECIMAL(12,2) NOT NULL,
 item_condition_out VARCHAR(255) NULL,
 item_condition_in VARCHAR(255) NULL,
 CONSTRAINT fk_item_rental FOREIGN KEY(rental_id) REFERENCES rentals(id),
 CONSTRAINT fk_item_unit FOREIGN KEY(console_unit_id) REFERENCES console_units(id),
 CONSTRAINT fk_item_rate FOREIGN KEY(rate_card_id) REFERENCES rate_cards(id),
 INDEX idx_item_unit(console_unit_id)
) ENGINE=InnoDB;

CREATE TABLE payments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 rental_id BIGINT UNSIGNED NOT NULL,
 received_by BIGINT UNSIGNED NOT NULL,
 payment_method ENUM('cash','transfer','qris','debit','other') NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 reference_number VARCHAR(100) NULL,
 paid_at DATETIME NOT NULL,
 notes VARCHAR(255) NULL,
 CONSTRAINT fk_payment_rental FOREIGN KEY(rental_id) REFERENCES rentals(id),
 CONSTRAINT fk_payment_user FOREIGN KEY(received_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 action VARCHAR(80) NOT NULL,
 entity_type VARCHAR(80) NOT NULL,
 entity_id BIGINT UNSIGNED NULL,
 ip_address VARCHAR(45) NULL,
 details JSON NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_audit_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_audit_entity(entity_type,entity_id,created_at)
) ENGINE=InnoDB;

INSERT INTO roles(role_key,role_name) VALUES
 ('admin','Administrator'),('staff','Staff/Operator');

INSERT INTO console_types(type_name,brand,model) VALUES
 ('PlayStation 4','Sony','PS4'),
 ('PlayStation 5','Sony','PS5'),
 ('Xbox Series X','Microsoft','Xbox Series X'),
 ('Xbox Series S','Microsoft','Xbox Series S'),
 ('Nintendo Switch','Nintendo','Switch'),
 ('ROG Ally','ASUS','ROG Ally'),
 ('Legion Go','Lenovo','Legion Go'),
 ('PSP','Sony','PlayStation Portable');

-- Buat akun admin pertama dengan password_hash() dari PHP; jangan menyimpan password plaintext di SQL.
-- Contoh PHP CLI: echo password_hash('GANTI_PASSWORD_KUAT', PASSWORD_DEFAULT);
-- INSERT INTO users(role_id,full_name,username,password_hash)
-- SELECT id,'Administrator','admin','HASH_HASIL_PASSWORD_HASH' FROM roles WHERE role_key='admin';
