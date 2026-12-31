<?php

require_once __DIR__ . "/../model/BarangModels.php";

class BarangControllers
{
    private $model;

    public function __construct()
    {
        $this->model = new BarangModels();
    }

    public function index()
    {
        $barang = $this->model->getAll();

        require __DIR__ . "/../views/barang/index.php";
    }

    public function create()
    {
        require __DIR__ . "/../views/barang/create.php";
    }
    public function store()
{
    $nama_barang = $_POST['nama_barang'];
    $kode_barang = $_POST['kode_barang'];
    $jumlah_barang = $_POST['jumlah_barang'];
    $tempat_barang = $_POST['tempat_barang'];

    $this->model->insert(
        $nama_barang,
        $kode_barang,
        $jumlah_barang,
        $tempat_barang
    );

    header("Location: index.php");
    exit;
}

public function edit($id)
{
    $data = $this->model->getById($id);

    if (!$data) {
        die("Data barang tidak ditemukan.");
    }

    require __DIR__ . "/../views/barang/edit.php";
}

// BarangControllers.php
public function update($id)
{
    $this->model->update(
        $id,
        $_POST['nama_barang'],
        $_POST['kode_barang'],
        $_POST['jumlah_barang'],
        $_POST['tempat_barang']
    );

    header("Location: index.php");
    exit;
}

public function delete($id)
{
    $this->model->delete($id);

    header("Location: index.php");
    exit;
}

}
