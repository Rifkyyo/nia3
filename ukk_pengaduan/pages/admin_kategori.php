<div class="category-box">
    <h3>Kategori</h3>

    <form method="post" class="add-form">
        <input type="text" name="nama" placeholder="Kategori Baru" required>
        <button name="add_kat">Tambah</button>
    </form>

    <table class="category-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $k = q("SELECT * FROM kategori");
        while ($r = mysqli_fetch_assoc($k)):
        ?>
            <tr>
                <td><?= $r['ket_kategori'] ?></td>
                <td>
                    <a href="?page=kategori&del_kat=<?= $r['id_kategori'] ?>"
                       class="delete-btn"
                       onclick="return confirm('Hapus kategori ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
