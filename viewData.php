<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: /CONTACT_APP/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT * FROM contacts WHERE user_id = ?"
);
$stmt->execute([$user_id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>My Contacts</title>
</head>
<body>

<h2>My Contacts</h2>

<a href="index.php">Add New Contact</a> |
<a href="logout.php">Logout</a>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?php echo $row["name"]; ?></td>
    <td><?php echo $row["phone"]; ?></td>
    <td><?php echo $row["email"]; ?></td>
    <td class="action-links">
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
