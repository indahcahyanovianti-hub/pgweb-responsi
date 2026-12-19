CREATE DATABASE IF NOT EXISTS db_spab_sleman
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_spab_sleman;

CREATE TABLE IF NOT EXISTS spab_schools (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  source_id VARCHAR(100) NOT NULL,
  school_name VARCHAR(255) NOT NULL,
  kapanewon VARCHAR(100) NULL,
  kalurahan VARCHAR(100) NULL,
  dusun VARCHAR(150) NULL,
  jenjang VARCHAR(50) NULL,
  status_sekolah VARCHAR(50) NULL,
  tahun VARCHAR(20) NULL,
  sumber_dana VARCHAR(150) NULL,
  ancaman VARCHAR(150) NULL,
  sumber_data VARCHAR(255) NULL,
  longitude DECIMAL(12,8) NULL,
  latitude DECIMAL(12,8) NULL,
  raw_properties JSON NULL,
  imported_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_source_id (source_id),
  KEY idx_school_name (school_name),
  KEY idx_kapanewon (kapanewon),
  KEY idx_jenjang (jenjang),
  KEY idx_tahun (tahun)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
