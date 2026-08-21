<?php 
if(!defined('aktif')){
    die('Anda tidak bisa mengakses secara langsung');
}else{
   // MEMANGGIL KONEKSI KE MYSQL
   include("include/config.php"); // Ganti path jika perlu
   $query = mysqli_query($conn, "
       SELECT * FROM kategori
       INNER JOIN destinasi ON kategori.kategori_ID = destinasi.kategori_ID
       INNER JOIN kabupaten ON kabupaten.kabupaten_ID = destinasi.kabupaten_ID 
       order by rand() limit 1;
   ");
?>
<section class="pt-5 pt-md-3" id="service">
<?php if (mysqli_num_rows($query) > 0) { ?>
    <?php while($row=mysqli_fetch_array($query)) { ?> 
    <div class="container">
        <div class="position-absolute z-index--1 end-0 d-none d-lg-block">
            <img src="assets/img/category/shape.svg" style="max-width: 200px" alt="service" />
        </div>
        <div class="mb-5 text-center">
            <h5 class="text-secondary">CATEGORY </h5>
            <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize"><?php echo $row['kategori_NAMA']?></h3>
        </div>
        <div class="row">
            <div class="col-lg-3 col-sm-6 mb-6">
                <div class="card service-card shadow shadow-hover rounded-3 text-center align-items-center" style="height :350px;">
                    <div class="card-body p-xxl-5 p-4"> 
                        <img src="images/<?php echo $row['destinasi_FOTO']; ?>" width="180" alt="Service" />
                        <h4 class="m-3"><?php echo $row['destinasi_NAMA']; ?></h4>
                        <p class="mb-0 fw-medium"><?php echo $row['destinasi_TRIP']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
<?php } ?>
</section>
<?php } ?>
