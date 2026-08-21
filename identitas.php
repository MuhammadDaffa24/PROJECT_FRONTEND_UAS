<?php
// Pastikan 'aktif' didefinisikan sebelum memeriksa
if (!defined('aktif')) {
    die('Anda tidak bisa mengakses file ini');
} else {
    // Memasukkan file konfigurasi
    include("include/config.php");

    // Query untuk mengambil identitas utama dan semua identitas
    $query = mysqli_query($conn, "SELECT * FROM identitas");

    if (!$query) {
        die("Gagal mengambil data identitas: " . mysqli_error($conn));
    }

    // Ambil data identitas utama
    $identitas_FOTO = mysqli_fetch_assoc($query);
}
?>

<div class="container-xxl py-5 wow fadeInUp">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                <h1 class="display-1">
                    <!-- Menampilkan gambar -->
                    <img src="images/<?php echo $identitas_FOTO['iden_FOTO']; ?>" alt="Service" />
                </h1>
                <!-- Menampilkan keterangan, nama, dan NIM -->
                <p class="mb-3"><?php echo $identitas_FOTO['iden_KET']; ?></p>
                <h1 class="mb-3"><?php echo $identitas_FOTO['iden_NAMA']; ?></h1>
                <p class="mb-3"><?php echo $identitas_FOTO['iden_NIM']; ?></p>
            </div>
        </div>
    </div>
</div>
