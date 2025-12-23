<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: /CONTACT_APP/login.php");
    exit;
}

$name  = $_POST["name"];
$phone = $_POST["phone"];
$email = $_POST["email"];

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "INSERT INTO contacts (name, phone, email, user_id)
     VALUES (?, ?, ?, ?)"
);
$stmt->execute([$name, $phone, $email, $user_id]);

header("Location: /CONTACT_APP/viewData.php");
exit;
?>
