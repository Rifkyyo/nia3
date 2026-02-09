<?php
$conn = mysqli_connect("localhost", "root", "", "ukk_pengaduan") or die("Koneksi gagal");
function q($s) { global $conn; return mysqli_query($conn, $s); }
?>