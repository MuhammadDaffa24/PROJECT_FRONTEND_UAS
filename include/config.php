<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "pariwisata";

    //Membuat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname);

    //Memeriksa konseksi benar atau salah
    if ($conn->connect_error) {
        die("koneksi failed: " . $conn->connect_error);
    }
    echo "koneksi sukses";
?>