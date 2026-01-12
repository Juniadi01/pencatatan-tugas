<?php
require "config/database.php";

$stmt = mysqli_prepare($conn,
"UPDATE tasks SET is_done=NOT is_done WHERE id=? AND user_id=?");
mysqli_stmt_bind_param($stmt,"ii",$_POST["id"],$_SESSION["user_id"]);
mysqli_stmt_execute($stmt);
header("Location: index.php");
