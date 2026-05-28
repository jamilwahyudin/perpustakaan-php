<?php
session_start();

include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$level = $_POST['level'];

$query = mysqli_query($conn,
"SELECT * FROM users
WHERE username='$username'
AND password='$password'
AND level='$level'");

$cek = mysqli_num_rows($query);

if($cek > 0){

    $_SESSION['username'] = $username;
    $_SESSION['level'] = $level;

    header("Location: index.php");

}else{

    echo "
    <script>
        alert('Login gagal!');
        window.location='login.php';
    </script>
    ";

}
?>