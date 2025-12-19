<?php
<?php
$host = "localhost";
$dbname = "itsm_db";
$user = "admin";
$pass = "admintest";

/* SET TIMEZONE KE WAKTU INDONESIA (WIB) */
date_default_timezone_set("Asia/Jakarta");

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=itsm_db;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    );
} 
catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
