<?php
require "config.php";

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

// AUTO GENERATE TICKET NUMBER
if (empty($ticket_number)) {
    $stmt = $pdo->prepare("
        SELECT ticket_number FROM tickets
        WHERE category = ?
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->execute([$category]);
    $last = $stmt->fetchColumn();

    if ($last) {
        $num = (int) filter_var($last, FILTER_SANITIZE_NUMBER_INT);
        $num++;
        $ticket_number = $category . "-" . str_pad($num, 3, "0", STR_PAD_LEFT);
    } else {
        $ticket_number = $category . "-001";
    }
}

$stmt = $pdo->prepare("
    INSERT INTO tickets (ticket_number, category, title, description, pic, created_at, closed_at, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([$ticket_number, $category, $title, $desc, $pic, $created, $closed, $status]);

header("Location: index.php");
exit;
?>
