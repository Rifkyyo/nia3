<?php
session_start();
include 'config.php';
$page = $_GET['page'] ?? 'login';
$msg = "";
if (isset($_POST['register'])) {
    // Amankan input NIS & kelas
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

    // Cek apakah NIS sudah terdaftar
    $c = q("SELECT * FROM siswa WHERE nis='$nis'");

    if (mysqli_num_rows($c) > 0) {
        // Jika sudah ada
        $msg = "NIS sudah terdaftar!";
    } else {
        // Jika belum, insert data siswa
        q("INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas')");
        $msg = "Data siswa berhasil ditambahkan.";

        // Jika bukan admin, arahkan ke halaman login
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
            header("Location:index.php?page=login");
        }
    }
}

/* =========================
   PROSES LOGIN
   ========================= */
if (isset($_POST['login'])) {
    // Ambil username & password
    $u = $_POST['username'];
    $p = $_POST['password'];

    // Login sebagai admin
    $a = q("SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($a) > 0) {
        $_SESSION['role'] = "admin";
        $_SESSION['user'] = $u;
        header("Location:index.php?page=aspirasi");
    }

    // Login sebagai siswa
    $s = q("SELECT * FROM siswa WHERE nis='$u' AND kelas='$p'");
    if (mysqli_num_rows($s) > 0) {
        $_SESSION['role'] = "siswa";
        $_SESSION['user'] = $u;
        header("Location:index.php?page=form");
    }

    // Jika login gagal
    $msg = "Login gagal!";
}

/* =========================
   LOGOUT
   ========================= */
if ($page == "logout") {
    session_destroy(); // Hapus session
    header("Location:index.php?page=login");
}

/* =========================
   TAMBAH ADMIN
   ========================= */
if (isset($_POST['add_admin'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    // Cek username admin
    $cek = q("SELECT * FROM admin WHERE username='$u'");
    if (mysqli_num_rows($cek) > 0) {
        $msg = "Username Admin sudah digunakan!";
    } else {
        // Insert admin baru
        q("INSERT INTO admin (username, password) VALUES ('$u', '$p')");
        $msg = "Admin baru berhasil ditambahkan!";
    }
}

/* =========================
   EDIT PASSWORD ADMIN
   ========================= */
if (isset($_POST['edit_admin'])) {
    q("UPDATE admin SET password='$_POST[password]' WHERE id_admin='$_POST[id_admin]'");
    $msg = "Password admin diperbarui!";
}

/* =========================
   HAPUS ADMIN
   ========================= */
if (isset($_GET['del_admin'])) {
    q("DELETE FROM admin WHERE id_admin='$_GET[del_admin]'");
}

/* =========================
   TAMBAH KATEGORI
   ========================= */
if (isset($_POST['add_kat'])) {
    q("INSERT INTO kategori VALUES(NULL,'$_POST[nama]')");
}

/* =========================
   HAPUS KATEGORI
   ========================= */
if (isset($_GET['del_kat'])) {
    q("DELETE FROM kategori WHERE id_kategori='$_GET[del_kat]'");
}

/* =========================
   EDIT DATA SISWA
   ========================= */
if (isset($_POST['edit_siswa'])) {
    q("UPDATE siswa SET kelas='$_POST[kelas]' WHERE nis='$_POST[nis]'");
}

/* =========================
   HAPUS SISWA
   ========================= */
if (isset($_GET['del_siswa'])) {
    q("DELETE FROM siswa WHERE nis='$_GET[del_siswa]'");
}

/* =========================
   KIRIM ASPIRASI (SISWA)
   ========================= */
if (isset($_POST['kirim'])) {
    // Ambil waktu sekarang
    $tgl = date("Y-m-d H:i:s");

    // Simpan aspirasi
    q("INSERT INTO input_aspirasi 
       (nis, id_kategori, lokasi, ket, waktu) 
       VALUES 
       ('$_SESSION[user]', '$_POST[id_kategori]', '$_POST[lokasi]', '$_POST[ket]', '$tgl')");

    $msg = "Aspirasi berhasil dikirim!";
}

/* =========================
   PROSES ASPIRASI (ADMIN)
   ========================= */
if (isset($_POST['proses'])) {
    $id = $_POST['id_pelaporan'];
    $st = $_POST['status'];
    $fb = $_POST['feedback'];

    // Cek apakah aspirasi sudah pernah diproses
    $c = q("SELECT * FROM aspirasi WHERE id_pelaporan='$id'");

    if (mysqli_num_rows($c) > 0) {
        // Update aspirasi
        q("UPDATE aspirasi SET status='$st', feedback='$fb' WHERE id_pelaporan='$id'");
    } else {
        // Ambil kategori dari tabel input
        $res = q("SELECT id_kategori FROM input_aspirasi WHERE id_pelaporan='$id'");
        $data = mysqli_fetch_assoc($res);

        // Insert ke tabel aspirasi
        q("INSERT INTO aspirasi 
           (id_pelaporan, id_kategori, status, feedback) 
           VALUES 
           ('$id', '$data[id_kategori]', '$st', '$fb')");
    }

    $msg = "Tanggapan diperbarui!";
}

/* =========================
   TAMPILAN HALAMAN
   ========================= */

// Header
include 'includes/header.php';

// Tampilkan pesan notifikasi jika ada
if ($msg) {
    echo "<div class='alert alert-primary alert-dismissible fade show' role='alert'>
            $msg
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
          </div>";
}

// Jika belum login → halaman login
if (!isset($_SESSION['role'])) {
    include 'pages/login.php';
} else {
    // Jika login sebagai siswa
    if ($_SESSION['role'] == "siswa") {
        if ($page == "form") include 'pages/siswa_form.php';
        elseif ($page == "histori") include 'pages/siswa_histori.php';
    }
    // Jika login sebagai admin
    else {
        if ($page == "aspirasi") include 'pages/admin_aspirasi.php';
        elseif ($page == "kategori") include 'pages/admin_kategori.php';
    }
}


