<?php require __DIR__ . "/../layout/header.php"; ?>

<h2 class="mb-4">
    Tambah Barang
</h2>

<div class="card shadow">

    <div class="card-body">

        <form
            action="index.php?action=store"
            method="POST"
        >

            <div class="mb-3">

                <label class="form-label">
                    Nama_Barang
                </label>

                <input
                    type="text"
                    name="nama_barang"
                    class="form-control"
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
                ></textarea>

            </div>

            <button
                type="submit"
                class="btn btn-success"
            >
                Simpan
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
