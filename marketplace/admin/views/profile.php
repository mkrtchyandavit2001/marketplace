<?php
include_once("./navbar.php");

session_start();
$user_id = $_SESSION['user_id'];

if (!$user_id) {
    $_SESSION["error"] = "Խնդրում ենք նախ մուտք գործել համակարգ!";
    header("Location: ../../registration/views/login.php");
    die;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <h1>Admin</h1>
</body>
</html>