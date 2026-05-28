<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>Login Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#0f172a;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            font-family:Poppins;
        }

        .login-box{
            width:400px;
            background:#1e293b;
            padding:40px;
            border-radius:20px;
            color:white;
        }

    </style>

</head>
<body>

<div class="login-box">

    <h2 class="text-center mb-4">
        📚 Login Perpustakaan
    </h2>

    <form action="proses_login.php" method="POST">

        <div class="mb-3">

            <label>Username</label>

            <input
                type="text"
                name="username"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Password</label>

            <input
                type="password"
                name="password"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Level</label>

            <select
                name="level"
                class="form-control">

                <option value="admin">Admin</option>
                <option value="user">User</option>

            </select>

        </div>

        <button class="btn btn-primary w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>