<?php
require "config.php";

$id            = $_POST["id"];
$category      = $_POST["category"];
$ticket_number = $_POST["ticket_number"];
$title         = $_POST["title"];
$desc          = $_POST["description"];
$pic           = $_POST["pic"];

$created = $_POST["created_date"] . " " . $_POST["created_time"] . ":00";

$closed = null;
if (!empty($_POST["closed_date"]) && !empty($_POST["closed_time"])) {
    $closed = $_POST["closed_date"] . " " . $_POST["closed_time"] . ":00";
}

$status = $closed ? "closed" : "open";

$stmt = $pdo->prepare("
 UPDATE tickets
 SET category=?, ticket_number=?, title=?, description=?, pic=?, created_at=?, closed_at=?, status=?
 WHERE id=?
");

$stmt->execute([$category, $ticket_number, $title, $desc, $pic, $created, $closed, $status, $id]);

header("Location: index.php");
exit;
?>
