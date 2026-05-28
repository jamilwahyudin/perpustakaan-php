<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Data User</title>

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
            box-shadow:0 10px 30px rgba(0,0,0,0.3);
        }

        .badge-custom{
            padding:8px 14px;
            border-radius:10px;
            font-size:14px;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="container-box">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h1>👥 Data User</h1>

            <a href="index.php" class="btn btn-primary">
                Dashboard
            </a>

        </div>

        <table class="table table-dark table-hover align-middle">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Level</th>
                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($d = mysqli_fetch_array($data)){
            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $d['username']; ?></td>

                    <td><?= $d['password']; ?></td>

                    <td>

                        <span class="badge bg-success badge-custom">

                            <?= $d['level']; ?>

                        </span>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>