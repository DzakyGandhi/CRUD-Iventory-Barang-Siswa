<?php

require_once __DIR__ . "/../../config/databases.php";

class BarangModels
{
    private $db;

    public function __construct()
    {
        $database = new Databases();
        $this->db = $database->connect();
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM barang ORDER BY no ASC");
    }

    public function getById($id)
{
    $stmt = $this->db->prepare("SELECT * FROM barang WHERE no = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

    public function insert($nama_barang, $kode_barang, $jumlah_barang, $tempat_barang)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO barang
            (nama_barang, kode_barang, jumlah_barang, tempat_barang)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama_barang,
            $kode_barang,
            $jumlah_barang,
            $tempat_barang
        );

        return $stmt->execute();
    }

    public function update($no, $nama_barang, $kode_barang, $jumlah_barang, $tempat_barang)
    {
        $stmt = $this->db->prepare(
            "UPDATE barang
            SET nama_barang=?, kode_barang=?, jumlah_barang=?, tempat_barang=?
            WHERE no=?"
        );

        $stmt->bind_param(
            "ssssi",
            $nama_barang,
            $kode_barang,
            $jumlah_barang,
            $tempat_barang,
            $no
        );

        return $stmt->execute();
    }

    public function delete($no)
    {
        $stmt = $this->db->prepare("DELETE FROM barang WHERE no = ?");
        $stmt->bind_param("i", $no);
        return $stmt->execute();
    }
}