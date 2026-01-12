<?php
require "config/database.php";

$stmt = mysqli_prepare($conn,
"INSERT INTO tasks (user_id,title,description,deadline)
 VALUES (?,?,?,?)");

mysqli_stmt_bind_param(
    $stmt,"isss",
    $_SESSION["user_id"],
    $_POST["title"],
    $_POST["description"],
    $_POST["deadline"]
);
mysqli_stmt_execute($stmt);
header("Location: index.php");
