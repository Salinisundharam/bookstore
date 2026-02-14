<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "salinitable";   // ✅ FIXED

try {

    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "Database Connected";

} catch(PDOException $e) {

    echo "Connection Failed: " . $e->getMessage();
    exit;
}
?>

