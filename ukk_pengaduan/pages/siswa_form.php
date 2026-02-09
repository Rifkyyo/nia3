<div class="form-box">
    <h3>Kirim Aspirasi</h3>
    <form method="post">
        <select name="id_kategori" required>
            <?php
            $k = q("SELECT * FROM kategori");
            while ($r = mysqli_fetch_assoc($k)) {
                echo "<option value='$r[id_kategori]'>$r[ket_kategori]</option>";
            }
            ?>
        </select>

        <input type="text" name="lokasi" placeholder="Lokasi" required>

        <textarea name="ket" rows="4" placeholder="Detail" required></textarea>

        <button name="kirim">Kirim</button>
    </form>
</div>
