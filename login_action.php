<?php
session_start();
require "db.php";

$email    = $_POST["email"];
$password = $_POST["password"];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user["password"])) {

    $_SESSION["user_id"]   = $user["id"];
    $_SESSION["user_name"] = $user["name"];

    header("Location: /CONTACT_APP/index.php");
    exit;

} else {
    echo "Invalid email or password";
}
?>
