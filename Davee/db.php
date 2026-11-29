<?php 
$host = 'localhost';
$db = 'db_product';
$user = 'root';
$password = '';

//untuk koneksi ke database
$conn = new mysqli($host, $user, $password, $db);

//Mengecek Koneksi
if ($conn->connect_error) {
    //Menghentikan eksekusi dan menampilkan tampilan error jika gagal
    die("connection failed: " . $conn->connect_error);
}
?>