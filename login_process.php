<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = trim($_POST["username"]);
    $p = trim($_POST["password"]);
    if (!empty($u) && !empty($p)) {
        $_SESSION["user"] = $u;
        header("Location: games.php");
        exit;
    }
    $msg = "❌ Please fill in all fields!";
    header("Location: login.php?msg=" . urlencode($msg));
    exit;
}
header("Location: login.php");
exit;
?>