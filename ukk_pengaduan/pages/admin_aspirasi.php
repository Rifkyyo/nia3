<div class="box">
    <h5>Cari Laporan</h5>
    <form method="get" class="filter-form">
        <input type="hidden" name="page" value="aspirasi">

        <input type="date" name="tgl" value="<?= $_GET['tgl'] ?? '' ?>">

        <select name="kat_cari">
            <option value="">Semua</option>
            <?php
            $kc = q("SELECT * FROM kategori");
            while ($rk = mysqli_fetch_assoc($kc)) {
                $sel = ($_GET['kat_cari'] ?? '') == $rk['id_kategori'] ? 'selected' : '';
                echo "<option value='$rk[id_kategori]' $sel>$rk[ket_kategori]</option>";
            }
            ?>
        </select>

        <button type="submit">Filter</button>
    </form>
</div>

<div class="box">
    <h3>Daftar Pengaduan</h3>

    <table>
        <thead>
            <tr>
                <th>Tgl / NIS</th>
                <th>Isi</th>
                <th>Tanggapan</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $where = " WHERE 1=1 ";
        if (!empty($_GET['tgl'])) {
            $where .= " AND DATE(ia.waktu) = '$_GET[tgl]' ";
        }
        if (!empty($_GET['kat_cari'])) {
            $where .= " AND ia.id_kategori = '$_GET[kat_cari]' ";
        }

        $h_admin = q("SELECT ia.*, ap.status, ap.feedback
                      FROM input_aspirasi ia
                      LEFT JOIN aspirasi ap ON ia.id_pelaporan = ap.id_pelaporan
                      $where
                      ORDER BY ia.id_pelaporan DESC");

        while ($rh = mysqli_fetch_assoc($h_admin)):
        ?>
            <tr>
                <td>
                    <span class="badge"><?= $rh['waktu'] ?></span><br>
                    <b>NIS: <?= $rh['nis'] ?></b>
                </td>
                <td>
                    <span class="lokasi">[<?= $rh['lokasi'] ?>]</span><br>
                    <?= $rh['ket'] ?>
                </td>
                <td>
                    <form method="post" class="update-box">
                        <input type="hidden" name="id_pelaporan" value="<?= $rh['id_pelaporan'] ?>">

                        <input type="text" name="feedback"
                               value="<?= $rh['feedback'] ?>"
                               placeholder="Feedback">

                        <select name="status">
                            <option value="Menunggu" <?= ($rh['status'] == 'Menunggu' || !$rh['status']) ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Proses" <?= $rh['status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="Selesai" <?= $rh['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>

                        <button name="proses">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
