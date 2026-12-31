<?php

require_once __DIR__ . "/../../config/databases.php";

class UserModel
{
    private $db;

    public function __construct()
    {
        $database = new Databases();
        $this->db = $database->connect();
    }

    public function findByUsername($username)
    {
        $stmt = $this->db->prepare(
            "SELECT `username`, `password` FROM login WHERE `username` = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}