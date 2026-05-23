-- PayHub Database Schema v2.1
-- Execute this schema after database creation

-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(255) UNIQUE NOT NULL,
    `phone` VARCHAR(20) UNIQUE NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `firstname` VARCHAR(100),
    `lastname` VARCHAR(100),
    `username` VARCHAR(100) UNIQUE,
    `user_type` ENUM('consumer', 'reseller', 'admin', 'super_admin') DEFAULT 'consumer',
    `status` ENUM('active', 'suspended', 'inactive', 'blacklisted') DEFAULT 'active',
    `kyc_level` ENUM('L0', 'L1', 'L2', 'L3') DEFAULT 'L0',
    `kyc_status` ENUM('pending', 'verified', 'rejected', 'expired') DEFAULT 'pending',
    `kyc_document_type` VARCHAR(50),
    `kyc_document_number` VARCHAR(100),
    `kyc_verified_at` DATETIME,
    `government_id_url` VARCHAR(500),
    `face_id_url` VARCHAR(500),
    `two_fa_enabled` BOOLEAN DEFAULT FALSE,
    `two_fa_secret` VARCHAR(255),
    `two_fa_backup_codes` TEXT,
    `biometric_enabled` BOOLEAN DEFAULT FALSE,
    `biometric_type` ENUM('none', 'fingerprint', 'face_id', 'iris') DEFAULT 'none',
    `last_login_at` DATETIME,
    `last_login_ip` VARCHAR(50),
    `api_key_active` VARCHAR(255) UNIQUE,
    `api_key_secondary` VARCHAR(255),
    `api_rate_limit` INT DEFAULT 1000,
    `preferred_currency` VARCHAR(10) DEFAULT 'NGN',
    `timezone` VARCHAR(50) DEFAULT 'Africa/Lagos',
    `notification_email` BOOLEAN DEFAULT TRUE,
    `notification_sms` BOOLEAN DEFAULT TRUE,
    `notification_push` BOOLEAN DEFAULT TRUE,
    `profile_image_url` VARCHAR(500),
    `referral_code` VARCHAR(50) UNIQUE,
    `referred_by_id` BIGINT UNSIGNED,
    `referral_earnings` DECIMAL(15,2) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME,
    INDEX idx_email (email),
    INDEX idx_phone (phone),
    INDEX idx_user_type (user_type),
    INDEX idx_status (status),
    INDEX idx_kyc_status (kyc_status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Wallets Table
CREATE TABLE IF NOT EXISTS `wallets` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
    `balance` DECIMAL(15,2) DEFAULT 0,
    `escrow_balance` DECIMAL(15,2) DEFAULT 0,
    `reserved_balance` DECIMAL(15,2) DEFAULT 0,
    `lifetime_spent` DECIMAL(15,2) DEFAULT 0,
    `lifetime_earned` DECIMAL(15,2) DEFAULT 0,
    `monthly_spent` DECIMAL(15,2) DEFAULT 0,
    `monthly_earned` DECIMAL(15,2) DEFAULT 0,
    `transaction_count` INT DEFAULT 0,
    `last_transaction_at` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_balance (balance)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Transactions Table
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `transaction_type` ENUM('airtime', 'data', 'cable', 'utility', 'exam_pin', 'gift_card', 'betting', 'wallet_topup', 'withdrawal', 'transfer', 'cashback') NOT NULL,
    `service_provider` VARCHAR(100),
    `network` VARCHAR(50),
    `amount` DECIMAL(15,2) NOT NULL,
    `commission` DECIMAL(15,2) DEFAULT 0,
    `cashback` DECIMAL(15,2) DEFAULT 0,
    `final_amount` DECIMAL(15,2),
    `recipient_phone` VARCHAR(20),
    `recipient_identifier` VARCHAR(255),
    `description` VARCHAR(500),
    `metadata` JSON,
    `status` ENUM('pending', 'processing', 'success', 'failed', 'reversed', 'partial') DEFAULT 'pending',
    `failure_reason` VARCHAR(500),
    `reference_id` VARCHAR(100) UNIQUE,
    `external_reference` VARCHAR(255),
    `gateway_used` VARCHAR(100),
    `retry_count` INT DEFAULT 0,
    `retry_at` DATETIME,
    `completed_at` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_reference_id (reference_id),
    INDEX idx_transaction_type (transaction_type),
    INDEX idx_created_at (created_at),
    INDEX idx_network (network)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payment Records Table
CREATE TABLE IF NOT EXISTS `payments` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `amount` DECIMAL(15,2) NOT NULL,
    `currency` VARCHAR(10) DEFAULT 'NGN',
    `gateway` ENUM('paystack', 'flutterwave', 'monnify', 'bank_transfer') NOT NULL,
    `status` ENUM('pending', 'processing', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    `payment_reference` VARCHAR(100) UNIQUE,
    `authorization_url` VARCHAR(500),
    `receipt_url` VARCHAR(500),
    `bank_name` VARCHAR(100),
    `account_number` VARCHAR(20),
    `transaction_id` VARCHAR(100),
    `metadata` JSON,
    `initiated_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `completed_at` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_gateway (gateway),
    INDEX idx_payment_reference (payment_reference)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- API Keys Table
CREATE TABLE IF NOT EXISTS `api_keys` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `key_type` ENUM('live', 'test') DEFAULT 'test',
    `public_key` VARCHAR(255) UNIQUE NOT NULL,
    `secret_key` VARCHAR(255) UNIQUE NOT NULL,
    `name` VARCHAR(100),
    `description` TEXT,
    `status` ENUM('active', 'revoked', 'expired') DEFAULT 'active',
    `last_used_at` DATETIME,
    `ip_whitelist` JSON,
    `rate_limit` INT DEFAULT 1000,
    `permissions` JSON,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `revoked_at` DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_public_key (public_key),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Service Routing Configuration Table
CREATE TABLE IF NOT EXISTS `service_routing` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `service_type` ENUM('airtime', 'data', 'cable', 'utility', 'exam_pin', 'betting', 'gift_card') NOT NULL,
    `provider_name` VARCHAR(100) NOT NULL,
    `network` VARCHAR(50),
    `data_size` VARCHAR(50),
    `priority` INT DEFAULT 1,
    `is_active` BOOLEAN DEFAULT TRUE,
    `failover_to` VARCHAR(100),
    `success_rate` DECIMAL(5,2),
    `avg_latency_ms` INT,
    `last_checked_at` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_routing (service_type, provider_name, network, data_size),
    INDEX idx_service_type (service_type),
    INDEX idx_is_active (is_active),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pricing & Commission Tiers Table
CREATE TABLE IF NOT EXISTS `pricing_tiers` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `service_type` ENUM('airtime', 'data', 'cable', 'utility', 'exam_pin', 'betting', 'gift_card') NOT NULL,
    `user_tier` ENUM('L0', 'L1', 'L2', 'L3', 'reseller') DEFAULT 'L0',
    `network` VARCHAR(50),
    `amount` VARCHAR(50),
    `markup_percent` DECIMAL(5,2),
    `fixed_commission` DECIMAL(10,2),
    `cashback_percent` DECIMAL(5,2),
    `is_active` BOOLEAN DEFAULT TRUE,
    `valid_from` DATETIME,
    `valid_until` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_pricing (service_type, user_tier, network, amount),
    INDEX idx_service_type (service_type),
    INDEX idx_user_tier (user_tier)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Email Queue Table
CREATE TABLE IF NOT EXISTS `email_queue` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED,
    `recipient_email` VARCHAR(255) NOT NULL,
    `subject` VARCHAR(500) NOT NULL,
    `template_name` VARCHAR(100),
    `template_data` JSON,
    `status` ENUM('pending', 'sent', 'failed', 'bounced') DEFAULT 'pending',
    `attempt_count` INT DEFAULT 0,
    `last_attempt_at` DATETIME,
    `error_message` TEXT,
    `scheduled_for` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    INDEX idx_scheduled_for (scheduled_for)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Audit Logs Table
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `admin_id` BIGINT UNSIGNED,
    `action_type` VARCHAR(100) NOT NULL,
    `resource_type` VARCHAR(100),
    `resource_id` VARCHAR(255),
    `old_values` JSON,
    `new_values` JSON,
    `ip_address` VARCHAR(50),
    `user_agent` VARCHAR(500),
    `status` ENUM('success', 'failed') DEFAULT 'success',
    `error_message` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_id (admin_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- API Logs Table
CREATE TABLE IF NOT EXISTS `api_logs` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED,
    `api_key_id` BIGINT UNSIGNED,
    `endpoint` VARCHAR(500),
    `method` VARCHAR(10),
    `request_data` JSON,
    `response_status` INT,
    `response_code` VARCHAR(50),
    `ip_address` VARCHAR(50),
    `user_agent` VARCHAR(500),
    `response_time_ms` INT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_endpoint (endpoint),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chargeback Records Table
CREATE TABLE IF NOT EXISTS `chargebacks` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `transaction_id` BIGINT UNSIGNED,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `amount` DECIMAL(15,2) NOT NULL,
    `reason` VARCHAR(500),
    `dispute_id` VARCHAR(100),
    `status` ENUM('pending', 'approved', 'rejected', 'refunded') DEFAULT 'pending',
    `evidence_url` VARCHAR(500),
    `reviewed_by` BIGINT UNSIGNED,
    `reviewed_at` DATETIME,
    `admin_notes` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create indexes for performance
CREATE INDEX idx_users_created_at ON users(created_at);
CREATE INDEX idx_transactions_created_at ON transactions(created_at);
CREATE INDEX idx_payments_created_at ON payments(created_at);
