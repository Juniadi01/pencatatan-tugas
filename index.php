<?php
require "config/database.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$status = $_GET["status"] ?? "all";

$sql = "SELECT * FROM tasks WHERE user_id=?";
if ($status === "done") $sql .= " AND is_done=1";
if ($status === "pending") $sql .= " AND is_done=0";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
mysqli_stmt_execute($stmt);
$tasks = mysqli_stmt_get_result($stmt);

/* Statistik */
$stats = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT 
            COUNT(*) total,
            SUM(is_done=1) done,
            SUM(is_done=0) pending
         FROM tasks WHERE user_id=".$_SESSION["user_id"]
    )
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pencatatan Tugas</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>📌 Pencatatan Tugas</h1>
    <p>Halo, <?= $_SESSION["username"] ?></p>
    <a href="logout.php">Logout</a>
</header>

<main class="container">

<section class="stats">
    <div>Total: <?= $stats["total"] ?></div>
    <div>Selesai: <?= $stats["done"] ?></div>
    <div>Belum: <?= $stats["pending"] ?></div>
</section>

<section class="card">
<form action="add.php" method="POST">
    <input name="title" placeholder="Judul tugas" required>
    <textarea name="description" placeholder="Deskripsi" required></textarea>
    <input type="date" name="deadline" required>
    <button>Tambah</button>
</form>
</section>

<section class="card">
<div class="filter">
    <a href="?status=all">Semua</a>
    <a href="?status=done">Selesai</a>
    <a href="?status=pending">Belum</a>
</div>

<?php while ($t = mysqli_fetch_assoc($tasks)): ?>
<div class="task <?= $t["is_done"] ? "done" : "" ?>">
    <form action="toggle.php" method="POST">
        <input type="hidden" name="id" value="<?= $t["id"] ?>">
        <button>✓</button>
    </form>

    <div class="info">
        <strong><?= htmlspecialchars($t["title"]) ?></strong>
        <p><?= htmlspecialchars($t["description"]) ?></p>
        <small>Deadline: <?= $t["deadline"] ?></small>
    </div>

    <a href="edit.php?id=<?= $t["id"] ?>">✏️</a>

    <form action="delete.php" method="POST">
        <input type="hidden" name="id" value="<?= $t["id"] ?>">
        <button>🗑</button>
    </form>
</div>
<?php endwhile; ?>
</section>

</main>

<footer>&copy; 2026 Pencatatan Tugas</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
