<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: /CONTACT_APP/login.php");
    exit;
}

$id      = $_POST["id"];
$name    = $_POST["name"];
$phone   = $_POST["phone"];
$email   = $_POST["email"];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "UPDATE contacts
     SET name = ?, phone = ?, email = ?
     WHERE id = ? AND user_id = ?"
);

$stmt->execute([$name, $phone, $email, $id, $user_id]);

header("Location: /CONTACT_APP/viewData.php");
exit;
?>
