<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: /CONTACT_APP/login.php");
    exit;
}

$id      = $_GET["id"];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "DELETE FROM contacts WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $user_id]);

header("Location: /CONTACT_APP/viewData.php");
exit;
?>
