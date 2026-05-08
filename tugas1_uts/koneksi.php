<?php
$conn = mysqli_connect("localhost", "root", "", "mywebsite");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>