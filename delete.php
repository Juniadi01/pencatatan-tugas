<?php
require "config/database.php";

$stmt = mysqli_prepare($conn,
"DELETE FROM tasks WHERE id=? AND user_id=?");
mysqli_stmt_bind_param($stmt,"ii",$_POST["id"],$_SESSION["user_id"]);
mysqli_stmt_execute($stmt);
header("Location: index.php");
