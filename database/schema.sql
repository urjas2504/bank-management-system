CREATE DATABASE IF NOT EXISTS bank_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bank_management;

CREATE TABLE IF NOT EXISTS users (
  user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  account_number CHAR(10) NOT NULL,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL,
  address TEXT NOT NULL,
  account_type VARCHAR(50) NOT NULL,
  balance DECIMAL(13,2) NOT NULL DEFAULT 0.00,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  kyc_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_account_number (account_number),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  admin_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (admin_id),
  UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS loans (
  loan_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  account_number CHAR(10) NOT NULL,
  loan_amount DECIMAL(13,2) NOT NULL,
  loan_type VARCHAR(100) NOT NULL,
  loan_purpose TEXT NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  remaining_amount DECIMAL(13,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (loan_id),
  KEY idx_loans_account_number (account_number)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cards (
  card_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  account_number CHAR(10) NOT NULL,
  card_type VARCHAR(100) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (card_id),
  KEY idx_cards_account_number (account_number)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
  customer_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_name VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL,
  account_type VARCHAR(50) NOT NULL,
  balance DECIMAL(13,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (customer_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transactions (
  transaction_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  account_number CHAR(10) NULL,
  customer_id INT UNSIGNED NULL,
  transaction_type VARCHAR(50) NOT NULL,
  amount DECIMAL(13,2) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (transaction_id),
  KEY idx_transactions_account_number (account_number),
  KEY idx_transactions_customer_id (customer_id)
) ENGINE=InnoDB;
