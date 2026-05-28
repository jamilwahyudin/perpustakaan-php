<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background:#0f172a;color:white;">

<div class="container mt-5">

    <h1>➕ Tambah Buku</h1>

    <form>

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label>Pengarang</label>
            <input type="text" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tahun</label>
            <input type="number" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" class="form-control">
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="data_buku.php" class="btn btn-primary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>