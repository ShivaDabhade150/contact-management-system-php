<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: /CONTACT_APP/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

    <title>Add Contact</title>
</head>
<body>

<h2>Add Contact</h2>

<p>
    Welcome <b><?php echo $_SESSION["user_name"]; ?></b> |
    <a href="logout.php">Logout</a>
</p>

<form method="post" action="save.php">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <button type="submit">Save Contact</button>
</form>

<br>
<a href="viewData.php">View Contacts</a>

</body>
</html>
