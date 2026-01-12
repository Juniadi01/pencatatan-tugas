<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "pencatatan_tugas");
if (!$conn) {
    die("Koneksi database gagal");
}
