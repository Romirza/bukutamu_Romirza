<?php
   include "koneksi.php";
  $nama = $_POST["nama"] ?? "";
  $email = $_POST["email"] ?? "";
  $pesan = $_POST["pesan"] ?? "";

 if(isset($_POST['submit'])){
   $nama_b = trim($nama_a);
   $email_b = trim($email_a);
   $pesan_b = trim($pesan_a);
   $query = mysqli_preapre($koneksi, "INSERT INTO tamu (nama, email, pesan) VALUES (?, ?, ?)");
   mysqli_stmt_bind_param($query, "sss", $nama_b, $email_b, $pesan_b);
   mysqli_stmt_execute($query);
   header("Location: tambah_data.php");
   exit;
 }
 ?>