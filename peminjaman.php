<?php
include 'koneksi.php';

/* TAMBAH PEMINJAMAN */
if(isset($_POST['simpan'])){

    $nama    = $_POST['nama_peminjam'];
    $judul   = $_POST['judul_buku'];
    $pinjam  = $_POST['tanggal_pinjam'];
    $kembali = $_POST['tanggal_kembali'];
    $status  = "Dipinjam";

    mysqli_query($conn, "INSERT INTO peminjaman
    (nama_peminjam, judul_buku, tanggal_pinjam, tanggal_kembali, status)
    VALUES
    ('$nama','$judul','$pinjam','$kembali','$status')");

    echo "<script>
        alert('Data peminjaman berhasil ditambahkan');
        window.location='peminjaman.php';
    </script>";
}

/* PROSES KEMBALIKAN */
if(isset($_GET['kembalikan'])){

    $id = $_GET['kembalikan'];

    $ambil = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_pinjam='$id'");
    $p = mysqli_fetch_array($ambil);

    $nama    = $p['nama_peminjam'];
    $judul   = $p['judul_buku'];
    $tanggal = date('Y-m-d');
    $denda   = 0;

    mysqli_query($conn, "INSERT INTO pengembalian
    (nama_pengembali, judul_buku, tanggal_pengembalian, denda)
    VALUES
    ('$nama','$judul','$tanggal','$denda')");

    mysqli_query($conn, "UPDATE peminjaman 
    SET status='Dikembalikan' 
    WHERE id_pinjam='$id'");

    echo "<script>
        alert('Buku berhasil dikembalikan');
        window.location='peminjaman.php';
    </script>";
}

$data = mysqli_query($conn, "SELECT * FROM peminjaman");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>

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
            <h1>📕 Data Peminjaman</h1>

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah
            </button>
        </div>

        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;
            while($d = mysqli_fetch_array($data)){
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['nama_peminjam']; ?></td>
                    <td><?= $d['judul_buku']; ?></td>
                    <td><?= $d['tanggal_pinjam']; ?></td>
                    <td><?= $d['tanggal_kembali']; ?></td>

                    <td>
                        <?php if($d['status'] == "Dipinjam"){ ?>
                            <span class="badge bg-warning">Dipinjam</span>
                        <?php } else { ?>
                            <span class="badge bg-success">Dikembalikan</span>
                        <?php } ?>
                    </td>

                    <td>
                        <?php if($d['status'] == "Dipinjam"){ ?>
                            <a href="peminjaman.php?kembalikan=<?= $d['id_pinjam']; ?>"
                               onclick="return confirm('Yakin buku ini sudah dikembalikan?')"
                               class="btn btn-success btn-sm">
                               Kembalikan
                            </a>
                        <?php } else { ?>
                            <button class="btn btn-secondary btn-sm" disabled>
                                Selesai
                            </button>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

<!-- MODAL TAMBAH -->

<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="text" name="nama_peminjam" class="form-control mb-3" placeholder="Nama Peminjam" required>

                    <input type="text" name="judul_buku" class="form-control mb-3" placeholder="Judul Buku" required>

                    <input type="date" name="tanggal_pinjam" class="form-control mb-3" required>

                    <input type="date" name="tanggal_kembali" class="form-control mb-3" required>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" name="simpan" class="btn btn-primary">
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