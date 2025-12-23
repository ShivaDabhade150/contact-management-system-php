<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: /CONTACT_APP/login.php");
    exit;
}

$id = $_GET["id"];
$user_id = $_SESSION["user_id"];

// fetch single contact
$stmt = $conn->prepare(
    "SELECT * FROM contacts WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $user_id]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    die("Contact not found");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

    <title>Edit Contact</title>
</head>
<body>

<h2>Edit Contact</h2>

<form method="post" action="update.php">
    <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">

    <input type="text" name="name"
           value="<?php echo $contact['name']; ?>" required><br><br>

    <input type="text" name="phone"
           value="<?php echo $contact['phone']; ?>" required><br><br>

    <input type="email" name="email"
           value="<?php echo $contact['email']; ?>"><br><br>

    <button type="submit">Update Contact</button>
</form>

<br>
<a href="viewData.php">Back</a>

</body>
</html>
