-- Run once against an existing Rental Console database.
-- Back up the database first. This only expands the password column;
-- it does not convert old MD5/plain-text passwords.
ALTER TABLE petugas MODIFY pass_petugas VARCHAR(255) NOT NULL;

-- Reset each staff password through a trusted admin process and store
-- PHP password_hash($password, PASSWORD_DEFAULT). Do not reuse demo passwords.
