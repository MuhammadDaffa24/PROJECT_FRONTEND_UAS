<?php
// Pastikan 'aktif' didefinisikan sebelum memeriksa
if (!defined('aktif')) {
    die('Anda tidak bisa mengakses file ini');
} else {
    // Memasukkan file konfigurasi
    include("../admin/include/config.php");

    // Query untuk mengambil testimoni utama dan semua testimoni
    $query = mysqli_query($conn, "SELECT * FROM testimoni");
    
    if (!$query) {
        die("Gagal mengambil data testimonial: " . mysqli_error($conn));
    }

    // Ambil data testimoni utama
    $testimoni_utama = mysqli_fetch_assoc($query);
}
?>

<section id="testimonial">
    <div class="container">
        <div class="row">
            <!-- Bagian Testimoni Utama -->
            <div class="col-lg-5">
                <div class="mb-8 text-start">
                    <h5 class="text-secondary">Testimonials</h5>
                    <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">
                        <?php echo htmlspecialchars($testimoni_utama['testimoni_UTAMA'], ENT_QUOTES, 'UTF-8'); ?>
                    </h3>
                </div>
            </div>
            
            <!-- Bagian Carousel Testimoni -->
            <div class="col-lg-1"></div>
            <div class="col-lg-6">
                <div class="pe-7 ps-5 ps-lg-0">
                    <div class="carousel slide carousel-fade position-static" id="testimonialIndicator" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <?php 
                            // Membuat indikator carousel secara dinamis
                            $index = 0;
                            mysqli_data_seek($query, 0); // Reset pointer hasil query
                            while ($index < mysqli_num_rows($query)) { 
                            ?>
                                <button 
                                    type="button" 
                                    data-bs-target="#testimonialIndicator" 
                                    data-bs-slide-to="<?php echo $index; ?>" 
                                    class="<?php echo $index === 0 ? 'active' : ''; ?>" 
                                    aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>" 
                                    aria-label="Testimonial <?php echo $index; ?>">
                                </button>
                            <?php 
                                $index++;
                            } 
                            ?>
                        </div>
                        <div class="carousel-inner">
                            <?php 
                            // Reset ulang pointer hasil query
                            mysqli_data_seek($query, 0);

                            // Menampilkan data testimonial
                            $isActive = 'active';
                            while ($row = mysqli_fetch_assoc($query)) { 
                            ?>
                                <div class="carousel-item position-relative <?php echo $isActive; ?>">
                                    <div class="card shadow" style="border-radius:10px;">
                                        <div class="position-absolute start-0 top-0 translate-middle">
                                            <img class="rounded-circle fit-cover" src="images/<?php echo htmlspecialchars($row['testimoni_FOTO'], ENT_QUOTES, 'UTF-8'); ?>" height="65" width="65" alt="<?php echo htmlspecialchars($row['testimoni_NAMA'], ENT_QUOTES, 'UTF-8'); ?>" />
                                        </div>
                                        <div class="card-body p-4">
                                            <h5 class="text-secondary"><?php echo htmlspecialchars($row['testimoni_JUDUL'], ENT_QUOTES, 'UTF-8'); ?></h5>
                                            <p class="fw-medium mb-4">&quot;<?php echo htmlspecialchars($row['testimoni_ISI'], ENT_QUOTES, 'UTF-8'); ?>&quot;</p>
                                            <h6 class="text-secondary"><?php echo htmlspecialchars($row['testimoni_NAMA'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                            <p class="fw-medium fs--1 mb-0"><?php echo htmlspecialchars($row['testimoni_LOKASI'], ENT_QUOTES, 'UTF-8'); ?></p>
                                        </div>
                                    </div>
                                    <div class="card shadow-sm position-absolute top-0 z-index--1 mb-3 w-100 h-100" style="border-radius:10px;transform:translate(25px, 25px)"> </div>
                                </div>
                            <?php 
                                $isActive = ''; // Hanya aktif untuk item pertama
                            } 
                            ?>
                        </div>
                        <div class="carousel-navigation d-flex flex-column flex-between-center position-absolute end-0 top-lg-50 bottom-0 translate-middle-y z-index-1 me-3 me-lg-0" style="height:60px;width:20px;">
                            <button class="carousel-control-prev position-static" type="button" data-bs-target="#testimonialIndicator" data-bs-slide="prev">
                                <img src="assets/img/icons/up.svg" width="16" alt="icon" />
                            </button>
                            <button class="carousel-control-next position-static" type="button" data-bs-target="#testimonialIndicator" data-bs-slide="next">
                                <img src="assets/img/icons/down.svg" width="16" alt="icon" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- end of .container-->
</section>
