<?php
require "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? 0;

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM tasks WHERE id=? AND user_id=?"
);
mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $id,
    $_SESSION["user_id"]
);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$task = mysqli_fetch_assoc($result);
if (!$task) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>✏️ Edit Tugas</h1>
</header>

<main class="container">
<section class="card">

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $task["id"] ?>">

    <label>
        Judul Tugas
        <input type="text" name="title"
               value="<?= htmlspecialchars($task["title"]) ?>" required>
    </label>

    <label>
        Deskripsi
        <textarea name="description" required><?= htmlspecialchars($task["description"]) ?></textarea>
    </label>

    <label>
        Deadline
        <input type="date" name="deadline"
               value="<?= $task["deadline"] ?>" required>
    </label>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>

</section>
</main>

<footer>&copy; 2026 Pencatatan Tugas</footer>
</body>
</html>

