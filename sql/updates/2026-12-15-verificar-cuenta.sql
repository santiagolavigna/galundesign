-- Verificación de correo y tope de altas por IP.
-- Las cuentas que ya existían quedan activadas.

ALTER TABLE buyers
  ADD COLUMN email_verified_at DATETIME NULL AFTER name;

UPDATE buyers
   SET email_verified_at = created_at
 WHERE email_verified_at IS NULL;

CREATE TABLE buyer_verifications (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  buyer_id BIGINT UNSIGNED NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_buyer_verifications_hash (token_hash),
  KEY idx_buyer_verifications_buyer (buyer_id),
  CONSTRAINT fk_buyer_verifications_buyer FOREIGN KEY (buyer_id) REFERENCES buyers (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE signup_attempts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ip VARCHAR(45) NOT NULL,
  attempted_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_signup_attempts_ip_time (ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
