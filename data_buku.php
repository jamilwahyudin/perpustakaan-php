<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $judul      = $_POST['judul_buku'];
    $pengarang  = $_POST['pengarang'];
    $penerbit   = $_POST['penerbit'];
    $tahun      = $_POST['tahun_terbit'];
    $kategori   = $_POST['kategori'];
    $stok       = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO buku
    (judul_buku, pengarang, penerbit, tahun_terbit, kategori, stok)
    VALUES(
        '$judul',
        '$pengarang',
        '$penerbit',
        '$tahun',
        '$kategori',
        '$stok'
    )");

    echo "
    <script>
        alert('Data buku berhasil ditambahkan');
        window.location='data_buku.php';
    </script>
    ";
}

$data = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>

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
            <h1>📚 Data Buku</h1>

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Buku
            </button>
        </div>

        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;
            while($d = mysqli_fetch_array($data)){
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['judul_buku']; ?></td>
                    <td><?= $d['pengarang']; ?></td>
                    <td><?= $d['penerbit']; ?></td>
                    <td><?= $d['tahun_terbit']; ?></td>
                    <td><?= $d['kategori']; ?></td>
                    <td><?= $d['stok']; ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="text" name="judul_buku" class="form-control mb-3" placeholder="Judul Buku" required>

                    <input type="text" name="pengarang" class="form-control mb-3" placeholder="Pengarang" required>

                    <input type="text" name="penerbit" class="form-control mb-3" placeholder="Penerbit" required>

                    <input type="number" name="tahun_terbit" class="form-control mb-3" placeholder="Tahun Terbit" required>

                    <input type="text" name="kategori" class="form-control mb-3" placeholder="Kategori" required>

                    <input type="number" name="stok" class="form-control mb-3" placeholder="Stok" required>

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