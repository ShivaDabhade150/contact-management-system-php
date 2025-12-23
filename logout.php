<?php
session_start();
session_destroy();

header("Location: /CONTACT_APP/login.php");
exit;
?>
