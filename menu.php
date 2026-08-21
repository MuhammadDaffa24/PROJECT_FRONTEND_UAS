<?php
// Pastikan 'aktif' didefinisikan sebelum melanjutkan
if (!defined('aktif')) {
    die('Anda tidak bisa mengakses file ini');
} else {
    // Memasukkan file konfigurasi
    include("../admin/include/config.php");

    // Query untuk mengambil data kategori dropdown
    $queryKategori = mysqli_query($conn, "SELECT * FROM kategori");
    // Query untuk mengambil data destinasi dropdown
    $queryDestinasi = mysqli_query($conn, "SELECT * FROM destinasi");
    ?>
    
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-5 d-block" data-navbar-on-scroll="data-navbar-on-scroll">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <img src="assets/img/logo.svg" height="34" alt="logo" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse border-top border-lg-0 mt-4 mt-lg-0" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto pt-2 pt-lg-0 font-base align-items-lg-center align-items-start">
                    <!-- Dropdown Kategori -->
                    <li class="nav-item dropdown px-3 px-lg-0">
                        <a class="d-inline-block ps-0 py-2 pe-3 text-decoration-none dropdown-toggle fw-medium" href="#" 
                            id="navbarKategoriDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Kategori
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius: 0.3rem;" aria-labelledby="navbarKategoriDropdown">
                            <?php if (mysqli_num_rows($queryKategori) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($queryKategori)): ?>
                                    <li>
                                        <a class="dropdown-item" href="kategoriwisata.php?kodekategori=<?php echo htmlspecialchars($row['kategori_ID'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars($row['kategori_NAMA'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li><span class="dropdown-item">Tidak ada kategori tersedia</span></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                    
                    <!-- Dropdown Destinasi -->
                    <li class="nav-item dropdown px-3 px-lg-0">
                        <a class="d-inline-block ps-0 py-2 pe-3 text-decoration-none dropdown-toggle fw-medium" href="#" 
                            id="navbarDestinasiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Destinasi
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius: 0.3rem;" aria-labelledby="navbarDestinasiDropdown">
                            <?php if (mysqli_num_rows($queryDestinasi) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($queryDestinasi)): ?>
                                    <li>
                                        <a class="dropdown-item" href="destinasi.php?codedestinasi=<?php echo htmlspecialchars($row['destinasi_ID'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars($row['destinasi_NAMA'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li><span class="dropdown-item">Tidak ada destinasi tersedia</span></li>
                            <?php endif; ?>
                        </ul>
                    </li>

                    <!-- Link Navigasi Lain: Booking dan Testimonial -->
                    <li class="nav-item px-3 px-xl-4">
                        <a class="nav-link fw-medium text-center py-2 py-lg-0" aria-current="page" href="#booking">Booking</a>
                    </li>
                    <li class="nav-item px-3 px-xl-4">
                        <a class="nav-link fw-medium text-center py-2 py-lg-0" aria-current="page" href="#testimonial">Testimonial</a>
                    </li>
                    <li class="nav-item px-3 px-xl-4">
                        <a class="nav-link fw-medium" aria-current="page" href="#!">Login</a>
                    </li>

                    <!-- Tombol Sign Up  -->
                    <li class="nav-item px-3 px-xl-4">
                        <a class="btn btn-outline-dark order-1 order-lg-0 fw-medium" href="#!">Sign Up</a>
                    </li>

                    <!-- Dropdown Bahasa -->
                    <li class="nav-item dropdown px-3 px-lg-0">
                        <a class="d-inline-block ps-0 py-2 pe-3 text-decoration-none dropdown-toggle fw-medium" href="#" 
                            id="navbarLanguageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">EN</a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius: 0.3rem;" aria-labelledby="navbarLanguageDropdown">
                            <li><a class="dropdown-item" href="#!">EN</a></li>
                            <li><a class="dropdown-item" href="#!">BN</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php
}
?>
