<div class="center-wrapper">
    <div class="auth-box">
        <?php if ($page == "register"): ?>
            <h4>Daftar Siswa</h4>
            <form method="post">
                <input type="text" name="nis" placeholder="NIS" required>
                <input type="text" name="kelas" placeholder="Kelas / Password" required>
                <button name="register">Daftar</button>
            </form>
        <?php else: ?>
            <h4>Login</h4>
            <form method="post">
                <input type="text" name="username" placeholder="Username / NIS" required>
                <input type="password" name="password" placeholder="Kelas / Password" required>
                <button name="login">Masuk</button>
            </form>
        <?php endif; ?>
    </div>
</div>
