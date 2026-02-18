<?php
require_once "../core/Database.php";

class User
{
    private $database;
    public function __construct()
    {
        $this->database = new Database();
    }

    public function getPDO()
    {
        return $this->database->getConnection();
    }

    public function addUser($username, $email, $password)
    {
        $sql = 'INSERT INTO users (id_user ,username , user_email , user_password , user_type) VALUES (null, ? , ? , ? , \'admin\') ;
        ';
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$username, $email, $password]);
        $user_id = $this->getPDO()->lastInsertId();

        $stmt2 = $this->getPDO()->prepare(
            'INSERT INTO admin (id_user) VALUE (?)'
        );
        $stmt2->execute([$user_id]);
        $admin_id = $this->getPDO()->lastInsertId();


        $stmt3 = $this->getPDO()->prepare(
            'INSERT INTO school (id_admin) VALUE (?) '
        );
        $stmt3->execute([$admin_id]);
        $school_id = $this->getPDO()->lastInsertId();

        $stmt4 = $this->getPDO()->prepare('UPDATE users SET id_school = ? WHERE id_user = ?');
        $stmt4->execute([$school_id, $user_id]);
        return [
            'user_id' => $user_id,
            'admin_id' => $admin_id,
            'school_id' => $school_id,
        ];
    }


    public function getUserByUserName($username)
    {
        $sql = "SELECT * FROM users WHERE username = ?";
        $user = $this->database->fetch($sql, [$username]);
        return $user ?: null;
    }
    public function getUserByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE user_email = ?";
        $user = $this->database->fetch($sql, [$email]);
        return $user ?: null;
    }

    public function findByCredentials($username_email, $role)
    {
        $sql = "SELECT * FROM users WHERE (username = ? OR user_email = ?) AND user_type = ?";
        $user = $this->database->fetch($sql, [$username_email , $username_email, $role]);
        return $user ?: null ;
    }

    public function getAdminIdAndSchoolIdByUserId($user_id)
    {
        $sql = "SELECT a.id_admin, s.id_school
            FROM admin a
            JOIN school s ON s.id_admin = a.id_admin
            WHERE a.id_user = ?";

        $ids = $this->database->fetch($sql , [$user_id]);
        return $ids;
    }
}

