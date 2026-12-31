<?php require __DIR__ . "/../layout/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Data Barang</h2>

    <a
        href="index.php?action=create"
        class="btn btn-success"
    >
        + Tambah Barang
    </a>

</div>

<div class="card shadow">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kode Barang</th>
                        <th>Jumlah Barang</th>
                        <th>Tempat Barang</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    foreach ($barang as $row):
                    ?>

                    <tr>

                        <td>
                            <?= $no++; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama_barang']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['kode_barang']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['jumlah_barang']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['tempat_barang']); ?>
                        </td>

                        <td>

                            <a href="index.php?action=edit&id=<?= $row['no'] ?>" class="btn btn-warning btn-sm">Edit</a>

                            <a
                                href="index.php?action=delete&id=<?= $row['no']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data?')"
                            >
                                Hapus
                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>