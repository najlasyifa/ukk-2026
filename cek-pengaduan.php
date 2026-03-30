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
    <title>Cek Pengaduan | Aplikasi Pengaduan Sarana Sekolah</title>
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
            <h3 class="text-center">Cek Pengaduan</h3>
            <p class="text-muted text-center mb-4">Aplikasi Pengaduan Sarana Sekolah</p>
            <hr>
            <div class="mb-3">
                <label class="form-label text-muted">NISN</label>
                <input type="number" class="form-control" name="nis" required placeholder="Masukkan NISN">
            </div>
             <div class="mb-3">
                <label class="form-label text-muted">Kelas</label>
                <select name="kelas" class="form-control" required>
                    <option value="">=== Pilih Kelas ===</option>
                    <option value="X PPLG 1">X PPLG 1</option>
                    <option value="X PPLG 2">X PPLG 2</option>
                    <option value="X PPLG 3">X PPLG 3</option>
                    <option value="XI RPL 1">XI RPL 1</option>
                    <option value="XI RPL 2">XI RPL 2</option>
                    <option value="XI RPL 3">XI RPL 3</option>
                    <option value="XII RPL 1">XII RPL 1</option>
                    <option value="XII RPL 2">XII RPL 2</option>
                    <option value="XII RPL 3">XII RPL 3</option>
                    <option value="X BP 1">X BP 1</option>
                    <option value="X BP 2">X BP 2</option>
                    <option value="XI PF 1">XI PF 1</option>
                    <option value="XI PF 2">XI PF 2</option>
                    <option value="XII PF 1">XII PF 1</option>
                    <option value="XII PF 2">XII PF 2</option>
                    <option value="X TJKT 1">X TJKT 1</option>
                    <option value="X TJKT 2">X TJKT 2</option>
                    <option value="X TJKT 3">X TJKT 3</option>
                    <option value="XI TKJ 1">XI TKJ 1</option>
                    <option value="XI TKJ 2">XI TKJ 2</option>
                    <option value="XI TKJ 3">XI TKJ 3</option>
                    <option value="XII TKJ 1">XII TKJ 1</option>
                    <option value="XII TKJ 2">XII TKJ 2</option>
                    <option value="XII TKJ 3">XII TKJ 3</option>
                    <option value="XI TJA">XI TJA</option>
                    <option value="XII TJA">XII TJA</option>
                </select>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary w-100 mb-2">CEK</button>
            <a href="index.php" class="btn btn-warning w-100 text-white">⬅️ Kembali</a>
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
    $nis = $_POST['nis'];
    $kelas = $_POST['kelas'];
    include "koneksi.php";

    $sql = "SELECT * FROM siswa WHERE nis='$nis' AND kelas='$kelas'";
    $data = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($data) > 0) {
        $_SESSION['nis'] = $nis;
        $_SESSION['kelas'] = $kelas;
        header("Location: lihat-pengaduan.php");
        exit();
    } else {
        $_SESSION['error'] = "Maaf Gagal! Periksa NISN dan Kelas Anda.";
        header("Location: cek-pengaduan.php");
        exit();
    }
}
?>