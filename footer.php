

<footer style="background-color: #2d3e50; color: white; padding: 20px 0;">
  <div style="display: flex; justify-content: space-around; flex-wrap: wrap; max-width: 1200px; margin: auto;">
    <!-- Kolom 1 -->
    <div style="flex: 1; min-width: 200px; margin: 10px;">
      <h4 style="color: #00cccc;">pesonajawa.com</h4>
      <p>Wisata Jawa Mempesona</p>
      <p>Pariwisata Solo</p>
      <p><a href="#" style="color: #00cccc; text-decoration: none;">Download SIPD App</a></p>
    </div>

    <!-- Kolom 2 -->
    <div style="flex: 1; min-width: 200px; margin: 10px;">
      <h4 style="color: #00cccc;">Travel & Hotel Information</h4>
      <ul style="list-style: none; padding: 0; line-height: 1.8;">
        <?php
        $query = "SELECT * FROM kategori"; // Query untuk mengambil data dari tabel kategori
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<li>" . htmlspecialchars($row['kategori_NAMA']) . "</li>"; // Menampilkan nama kategori
            }
        } else {
            echo "<li>Tidak ada kategori tersedia</li>";
        }
        ?>
      </ul>
    </div>

    <!-- Kolom 3 -->
    <div style="flex: 1; min-width: 200px; margin: 10px;">
      <h4 style="color: #00cccc;">Contact Us</h4>
      <p>admin@pesonajawa.com</p>
    </div>
  </div>
</footer>
