<?php require __DIR__ . "/../layout/header.php"; ?>

<h2 class="mb-4 ">
    Edit Barang
</h2>

<div class="card shadow">

    <div class="card-body">

        <form
            action="index.php?action=update&id=<?= $data['no']; ?>"
            method="POST"
        >
            <div class="mb-3">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nama Barang
                </label>

                <input
                    type="text"
                    name="nama_barang"
                    class="form-control"
                    value="<?= htmlspecialchars($data['nama_barang']); ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Kode Barang
                </label>

                <input
                    type="text"
                    name="kode_barang"
                    class="form-control"
                    value="<?= htmlspecialchars($data['kode_barang']); ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jumlah Barang
                </label>

                <input
                    type="text"
                    name="jumlah_barang"
                    class="form-control"
                    value="<?= htmlspecialchars($data['jumlah_barang']); ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Tempat Barang
                </label>

                <textarea
                    name="tempat_barang"
                    class="form-control"
                    rows="4"
                    required
                ><?= htmlspecialchars($data['tempat_barang']); ?></textarea>

            </div>

            <button
                type="submit"
                class="btn btn-warning"
            >
                Update
            </button>

            <a
                href="index.php"
                class="btn btn-secondary"
            >
                Kembali
            </a>

        </form>

    </div>

</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>