-- Individual Project Enhancement: login information stored in the Staffs table
-- Passwords are stored as MD5 hashes. Role is either 'Admin' or 'Normal Staff'.

ALTER TABLE tbl_staffs_a218538
  ADD COLUMN fld_staff_password VARCHAR(32) NULL AFTER fld_staff_email,
  ADD COLUMN fld_staff_role VARCHAR(20) NOT NULL DEFAULT 'Normal Staff' AFTER fld_staff_password;

-- Admin account: S001 (daniel.wong@example.com), password admin123
UPDATE tbl_staffs_a218538 SET fld_staff_role = 'Admin', fld_staff_password = MD5('admin123') WHERE fld_staff_num = 'S001';

-- Every other staff is Normal Staff, password staff123
UPDATE tbl_staffs_a218538 SET fld_staff_role = 'Normal Staff', fld_staff_password = MD5('staff123') WHERE fld_staff_num <> 'S001';
