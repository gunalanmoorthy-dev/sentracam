<?php

class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // READ all records (the password hash is never sent to the views)
    public function readAll() {
        $sql = "SELECT fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email, fld_staff_role
                FROM tbl_staffs_a218538 ORDER BY fld_staff_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $rows;
    }

    // READ the staff who is trying to log in (by email or staff ID)
    public function readByLogin($username) {
        $sql = "SELECT * FROM tbl_staffs_a218538
                WHERE fld_staff_email = :email OR fld_staff_num = :staff_num
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $username, PDO::PARAM_STR);
        $stmt->bindValue(':staff_num', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE a new record
    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a218538
                (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email,
                 fld_staff_password, fld_staff_role)
                VALUES
                (:staff_num, :staff_name, :staff_phone, :staff_email,
                 :staff_password, :staff_role)";

        $stmt = $this->db->prepare($sql);

        $staff_num      = $data['staff_num'];
        $staff_name     = $data['staff_name'];
        $staff_phone    = $data['staff_phone'];
        $staff_email    = $data['staff_email'];
        $staff_password = md5($data['staff_password']);   // stored as an MD5 hash
        $staff_role     = $data['staff_role'];

        $stmt->bindValue(':staff_num',      $staff_num,      PDO::PARAM_STR);
        $stmt->bindValue(':staff_name',     $staff_name,     PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone',    $staff_phone,    PDO::PARAM_STR);
        $stmt->bindValue(':staff_email',    $staff_email,    PDO::PARAM_STR);
        $stmt->bindValue(':staff_password', $staff_password, PDO::PARAM_STR);
        $stmt->bindValue(':staff_role',     $staff_role,     PDO::PARAM_STR);

        $result = $stmt->execute();

        return $result;
    }

    // READ a single record by ID
    public function readById($id) {
        $sql = "SELECT fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email, fld_staff_role
                FROM tbl_staffs_a218538 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row;
    }

    // UPDATE a record. A blank password keeps the current password.
    public function update($data) {
        $changePassword = ($data['staff_password'] ?? '') !== '';

        $sql = "UPDATE tbl_staffs_a218538
        SET fld_staff_num = :new_staff_num,
            fld_staff_name = :staff_name,
            fld_staff_phone = :staff_phone,
            fld_staff_email = :staff_email,
            fld_staff_role = :staff_role"
            . ($changePassword ? ", fld_staff_password = :staff_password" : "") . "
        WHERE fld_staff_num = :original_staff_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_staff_num', $data['original_staff_num'], PDO::PARAM_STR);
        $stmt->bindValue(':new_staff_num', $data['staff_num'],   PDO::PARAM_STR);
        $stmt->bindValue(':staff_name',    $data['staff_name'],  PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone',   $data['staff_phone'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_email',   $data['staff_email'], PDO::PARAM_STR);
        $stmt->bindValue(':staff_role',    $data['staff_role'],  PDO::PARAM_STR);
        if ($changePassword) {
            $stmt->bindValue(':staff_password', md5($data['staff_password']), PDO::PARAM_STR);
        }

        $result = $stmt->execute();

        return $result;
    }

    // DELETE a record
    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a218538 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':staff_num', $id, PDO::PARAM_STR);
        $result = $stmt->execute();
        return $result;
    }
}

?>
