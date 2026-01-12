<?php
require "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE tasks 
     SET title=?, description=?, deadline=?
     WHERE id=? AND user_id=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssii",
    $_POST["title"],
    $_POST["description"],
    $_POST["deadline"],
    $_POST["id"],
    $_SESSION["user_id"]
);

mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
