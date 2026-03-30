<?php
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Aplikasi Pengaduan Sarana Sekolah</title>
    <link href ="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="vh-100 justify-content-center row align-content-center">
        <form action="#" method="POST" class="col-md-3 bg-white border rounded-4 p-3 shadow-sm">
            <?php
            if (isset($_SESSION['error'])) {
                echo "<div class='alert alert-danger text-center'>" . $_SESSION['error'] . "</div>";
                unset($_SESSION['error']);
            }
            ?>
            <h3 class="text-center">Login Admin</h3>
            <p class="text-muted text-center mb-4">Aplikasi Pengaduan Sarana Sekolah</p>
            <hr>
            <div class="mb-3">
                <label class="form-label text-muted">Username</label>
                <input type="text" class="form-control" id="username" name="username" required placeholder="Masukkan username">
            </div>
            <div class="mb-3">
                <label class="form-label text-muted">Password</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" name="tombol" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_POST['tombol'])) {
    // Cegah caching
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    include "koneksi.php";
    $username = $_POST['username'];
    $password = $_POST['password'];
    include "koneksi.php";

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $data = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($data) > 0) {
        $_SESSION['login'] = true;
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Login Gagal! Periksa username dan password Anda.";
        header("Location: login-admin.php");
        exit();
    }
}
?>