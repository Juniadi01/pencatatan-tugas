<?php
require "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

/* Statistik user */
$stmt = mysqli_prepare(
    $conn,
    "SELECT 
        COUNT(*) total,
        SUM(is_done=1) selesai,
        SUM(is_done=0) pending
     FROM tasks WHERE user_id=?"
);
mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
mysqli_stmt_execute($stmt);
$stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil User</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>👤 Profil Pengguna</h1>
</header>

<main class="container">
<section class="card">

<p><strong>Username:</strong> <?= htmlspecialchars($_SESSION["username"]) ?></p>

<div class="stats">
    <div>Total Tugas<br><strong><?= $stats["total"] ?></strong></div>
    <div>Selesai<br><strong><?= $stats["selesai"] ?></strong></div>
    <div>Belum Selesai<br><strong><?= $stats["pending"] ?></strong></div>
</div>

<a href="index.php">← Kembali ke Dashboard</a>

</section>
</main>

<footer>&copy; 2026 Pencatatan Tugas</footer>
</body>
</html>
