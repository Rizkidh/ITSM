<?php
require "config.php";

$pdo->exec("
CREATE TABLE IF NOT EXISTS tickets (
 id INT AUTO_INCREMENT PRIMARY KEY,
 ticket_number VARCHAR(50) NULL,
 title VARCHAR(255),
 description TEXT,
 pic VARCHAR(255),
 created_at DATETIME,
 closed_at DATETIME NULL,
 status VARCHAR(20)
);
");

echo "Database initialized.";
?>
