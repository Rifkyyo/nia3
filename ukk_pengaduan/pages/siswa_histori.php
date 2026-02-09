<div class="history-box">
    <h3>Histori Aspirasi</h3>

    <?php
    $h = q("SELECT ia.*, ap.status, ap.feedback
            FROM input_aspirasi ia
            LEFT JOIN aspirasi ap ON ia.id_pelaporan = ap.id_pelaporan
            WHERE ia.nis = '$_SESSION[user]'
            ORDER BY ia.id_pelaporan DESC");

    while ($r = mysqli_fetch_assoc($h)):
        $status = $r['status'] ?? 'Menunggu';
        $classStatus = ($status == 'Selesai') ? 'status-success' : 'status-warning';
    ?>
        <div class="history-item">
            <h5>Lokasi: <?= $r['lokasi'] ?></h5>
            <span class="time-badge"><?= $r['waktu'] ?></span>

            <p><?= $r['ket'] ?></p>

            <div class="status-box">
                <strong>Status:</strong>
                <span class="status <?= $classStatus ?>"><?= $status ?></span><br>
                <strong>Feedback:</strong>
                <?= $r['feedback'] ?: 'Belum ada' ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>
