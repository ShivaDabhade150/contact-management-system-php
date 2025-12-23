<?php
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=contact_db",
        "root",
        "123456"
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage(); // 👈 IMPORTANT
}
?>
