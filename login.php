<?php
require "config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id FROM users WHERE username=? AND password=?"
    );

    $password = hash("sha256", $_POST["password"]);
    mysqli_stmt_bind_param($stmt, "ss", $_POST["username"], $password);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    if ($user = mysqli_fetch_assoc($result)) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $_POST["username"];
        header("Location: index.php");
        exit;
    }
    $error = "Login gagal";
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/style.css">
<title>Login - Pencatatan Tugas</title>
</head>
<body class="center">

<form method="POST" class="card">
    <h2>Login</h2>
    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Login</button>
    <?= isset($error) ? "<p class='error'>$error</p>" : "" ?>
</form>

</body>
</html>
