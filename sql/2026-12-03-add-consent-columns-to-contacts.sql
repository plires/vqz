-- Migration: add GDPR consent columns to `contacts`
-- Date: 2026-12-03
--
-- Why: clases/repoContactsSQL.php inserts `consent_accepted_at` and `consent_ip`
-- since the GDPR contact-form consent change. If these columns are missing, every
-- contact form submission fails (nothing is saved and no email is sent).
--
-- 1) Check first whether the columns already exist (run this alone):
--
--    SELECT COLUMN_NAME
--    FROM INFORMATION_SCHEMA.COLUMNS
--    WHERE TABLE_SCHEMA = DATABASE()
--      AND TABLE_NAME = 'contacts'
--      AND COLUMN_NAME IN ('consent_accepted_at', 'consent_ip');
--
--    - 2 rows: nothing to do, do NOT run the ALTER below.
--    - 0 rows: run the ALTER below.
--    - 1 row:  run only the ADD COLUMN line for the missing column.
--
-- 2) Migration (additive only: existing rows keep their data, new columns start as NULL):

ALTER TABLE `contacts`
  ADD COLUMN `consent_accepted_at` TIMESTAMP NULL DEFAULT NULL AFTER `created_at`,
  ADD COLUMN `consent_ip` VARCHAR(45) NULL DEFAULT NULL AFTER `consent_accepted_at`;

-- Rollback (removes the columns and any consent data stored in them):
-- ALTER TABLE `contacts` DROP COLUMN `consent_ip`, DROP COLUMN `consent_accepted_at`;
