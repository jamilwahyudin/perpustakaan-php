<?php
include 'koneksi.php';

/*
=================================
TAMBAH DATA PENGEMBALIAN
=================================
*/

if(isset($_POST['simpan'])){

    $nama       = $_POST['nama_pengembali'];
    $judul      = $_POST['judul_buku'];
    $tanggal    = $_POST['tanggal_pengembalian'];
    $denda      = $_POST['denda'];

    mysqli_query($conn, "INSERT INTO pengembalian
    (nama_pengembali, judul_buku, tanggal_pengembalian, denda)
    VALUES(
        '$nama',
        '$judul',
        '$tanggal',
        '$denda'
    )");

    echo "
    <script>
        alert('Data pengembalian berhasil ditambahkan');
        window.location='pengembalian.php';
    </script>
    ";
}

/*
=================================
AMBIL DATA
=================================
*/

$data = mysqli_query($conn, "SELECT * FROM pengembalian");

?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Pengembalian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#0f172a;
            color:white;
            font-family:Poppins;
        }

        .container-box{
            background:#1e293b;
            padding:30px;
            border-radius:20px;
            margin-top:40px;
        }

        .modal-content{
            color:black;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="container-box">

        <div class="d-flex justify-content-between mb-4">

            <h1>📗 Data Pengembalian</h1>

            <button
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">

                + Tambah

            </button>

        </div>

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Pengembali</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Denda</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($d = mysqli_fetch_array($data)){
            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $d['nama_pengembali']; ?></td>

                    <td><?= $d['judul_buku']; ?></td>

                    <td><?= $d['tanggal_pengembalian']; ?></td>

                    <td>
                        Rp <?= number_format($d['denda'],0,',','.'); ?>
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<!-- =================================
MODAL TAMBAH DATA
================================= -->

<div class="modal fade" id="modalTambah">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Pengembalian
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <input
                        type="text"
                        name="nama_pengembali"
                        class="form-control mb-3"
                        placeholder="Nama Pengembali"
                        required>

                    <input
                        type="text"
                        name="judul_buku"
                        class="form-control mb-3"
                        placeholder="Judul Buku"
                        required>

                    <input
                        type="date"
                        name="tanggal_pengembalian"
                        class="form-control mb-3"
                        required>

                    <input
                        type="number"
                        name="denda"
                        class="form-control mb-3"
                        placeholder="Denda"
                        required>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        name="simpan"
                        class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>