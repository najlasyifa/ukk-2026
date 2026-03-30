<?php

$koneksi = mysqli_connect("localhost", "root", "", "pengaduan_sarana_sekolah");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>