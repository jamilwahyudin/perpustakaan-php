<?php
include 'koneksi.php';

/*
====================================
HITUNG TOTAL DATA
====================================
*/

$total_buku = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM buku")
);

$total_user = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

$total_peminjaman = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM peminjaman")
);

$total_pengembalian = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM pengembalian")
);

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Laporan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#0f172a;
            color:white;
            font-family:Poppins;
        }

        .card-laporan{
            border-radius:20px;
            padding:30px;
            color:white;
            box-shadow:0 10px 20px rgba(0,0,0,0.3);
            transition:0.3s;
        }

        .card-laporan:hover{
            transform:translateY(-5px);
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-5">

        <h1>📊 Laporan Sistem</h1>

        <a href="index.php" class="btn btn-primary">
            Dashboard
        </a>

    </div>

    <div class="row g-4">

        <!-- TOTAL BUKU -->

        <div class="col-md-3">

            <div class="card-laporan bg-primary">

                <h4>Total Buku</h4>

                <h1><?= $total_buku; ?></h1>

            </div>

        </div>

        <!-- USER -->

        <div class="col-md-3">

            <div class="card-laporan bg-success">

                <h4>Total User</h4>

                <h1><?= $total_user; ?></h1>

            </div>

        </div>

        <!-- PEMINJAMAN -->

        <div class="col-md-3">

            <div class="card-laporan bg-warning text-dark">

                <h4>Peminjaman</h4>

                <h1><?= $total_peminjaman; ?></h1>

            </div>

        </div>

        <!-- PENGEMBALIAN -->

        <div class="col-md-3">

            <div class="card-laporan bg-danger">

                <h4>Pengembalian</h4>

                <h1><?= $total_pengembalian; ?></h1>

            </div>

        </div>

    </div>

    <!-- TABEL LAPORAN -->

    <div class="mt-5">

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>Kategori</th>
                    <th>Jumlah Data</th>

                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>Total Buku</td>
                    <td><?= $total_buku; ?></td>
                </tr>

                <tr>
                    <td>Total User</td>
                    <td><?= $total_user; ?></td>
                </tr>

                <tr>
                    <td>Total Peminjaman</td>
                    <td><?= $total_peminjaman; ?></td>
                </tr>

                <tr>
                    <td>Total Pengembalian</td>
                    <td><?= $total_pengembalian; ?></td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>