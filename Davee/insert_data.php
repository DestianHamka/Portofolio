<?php 
include_once 'dbcs.php';

$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$sql = "INSERT INTO customers (name, address, phone) VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param('sss', $name, $address, $phone);

if ($stmt->execute()) {
    echo "<script>
        alert('Registrasi Berhasil');
        location.href = 'insert_data_form.php';
    </script>";

} else {
    echo "<script>
        alert('Registrasi Gagal');
        location.href = 'insert_data_form.php';
    </script>";
}
?>