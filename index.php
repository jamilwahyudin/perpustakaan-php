<?php
session_start();

include 'koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

/*
====================================
HITUNG DATA DATABASE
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#0f172a;
            color:white;
            font-family:Poppins;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#1e293b;
            position:fixed;
            padding:20px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:12px;
            margin-bottom:10px;
            border-radius:10px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#3b82f6;
        }

        .content{
            margin-left:270px;
            padding:30px;
        }

        .card-box{
            padding:25px;
            border-radius:20px;
            color:white;
            box-shadow:0 10px 20px rgba(0,0,0,0.3);
            transition:0.3s;
        }

        .card-box:hover{
            transform:translateY(-5px);
        }

    </style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2 class="mb-5">
        📚 LibrarySys
    </h2>

    <a href="index.php">Dashboard</a>

    <a href="data_buku.php">Data Buku</a>

    <a href="peminjaman.php">Peminjaman</a>

    <a href="pengembalian.php">Pengembalian</a>

    <a href="data_user.php">Data User</a>

    <a href="laporan.php">Laporan</a>

    <a href="logout.php">Logout</a>

</div>

<!-- CONTENT -->

<div class="content">

    <h1 class="mb-5">
        Selamat Datang,
        <?php echo $_SESSION['username']; ?>
    </h1>

    <div class="row g-4">

        <!-- TOTAL BUKU -->

        <div class="col-md-3">

            <div class="card-box bg-primary">

                <h4>Total Buku</h4>

                <h1>
                    <?php echo $total_buku; ?>
                </h1>

            </div>

        </div>

        <!-- USER -->

        <div class="col-md-3">

            <div class="card-box bg-success">

                <h4>User</h4>

                <h1>
                    <?php echo $total_user; ?>
                </h1>

            </div>

        </div>

        <!-- PEMINJAMAN -->

        <div class="col-md-3">

            <div class="card-box bg-warning text-dark">

                <h4>Peminjaman</h4>

                <h1>
                    <?php echo $total_peminjaman; ?>
                </h1>

            </div>

        </div>

        <!-- PENGEMBALIAN -->

        <div class="col-md-3">

            <div class="card-box bg-danger">

                <h4>Pengembalian</h4>

                <h1>
                    <?php echo $total_pengembalian; ?>
                </h1>

            </div>

        </div>

    </div>

</div>

</body>
</html>