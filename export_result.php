<?php
require "config.php";

/* Hitung durasi dalam format manusia */
function hitungDurasi($start, $end) {
    if (!$end) return "";
    $s = strtotime($start);
    $e = strtotime($end);
    $diff = $e - $s;

    $days = floor($diff / 86400);
    $hours = floor(($diff % 86400) / 3600);
    $mins = floor(($diff % 3600) / 60);

    $out = "";
    if ($days) $out .= $days . " hari ";
    if ($hours) $out .= $hours . " jam ";
    if ($mins) $out .= $mins . " menit ";

    return trim($out);
}

/* Ambil mode export */
$mode = $_GET["mode"] ?? "daily";

/* Filter berdasarkan mode */
if ($mode === "daily") {

    $date = $_GET["date"];
    $where = "DATE(created_at)='$date'";

} elseif ($mode === "weekly") {

    $weekNum = $_GET["week_num"];
    $month = $_GET["week_month"];
    $year = $_GET["week_year"];

    if ($weekNum == 1) {
        $startDay = 1; $endDay = 7;
    } elseif ($weekNum == 2) {
        $startDay = 8; $endDay = 14;
    } elseif ($weekNum == 3) {
        $startDay = 15; $endDay = 21;
    } else {
        $startDay = 22; 
        $endDay = date('t', strtotime("$year-$month-01"));
    }

    $startStr = sprintf("%04d-%02d-%02d", $year, $month, $startDay);
    $endStr = sprintf("%04d-%02d-%02d", $year, $month, $endDay);

    $where = "DATE(created_at) BETWEEN '$startStr' AND '$endStr'";

} elseif ($mode === "monthly") {

    $month = $_GET["month"];
    $year = $_GET["year"];
    $where = "MONTH(created_at)='$month' AND YEAR(created_at)='$year'";

} elseif ($mode === "yearly") {

    $year = $_GET["year"];
    $where = "YEAR(created_at)='$year'";

} else {
    die("Invalid export mode");
}

/* Query data */
$stmt = $pdo->query("SELECT * FROM tickets WHERE $where ORDER BY created_at ASC");
$rows = $stmt->fetchAll();

/* File CSV */
$filename = "ITSM_Export_" . date("Ymd_His") . ".csv";

/* Header CSV */
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=$filename");

/* Output buffer */
$output = fopen("php://output", "w");

/* Add BOM for Excel UTF-8 compatibility */
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

/* Header kolom CSV */
fputcsv($output, [
    "ID",
    "Ticket Number",
    "Category",
    "Title",
    "Description",     // ⭐ BARU DITAMBAHKAN
    "PIC",
    "Created At",
    "Closed At",
    "Duration",
    "Status"
]);

/* Isi CSV */
foreach ($rows as $r) {

    $duration = hitungDurasi($r["created_at"], $r["closed_at"]);

    fputcsv($output, [
        $r["id"],
        $r["ticket_number"],
        $r["category"],
        $r["title"],
        $r["description"],   // ⭐ DESCRIPTION MASUK DI SINI
        $r["pic"],
        $r["created_at"],
        $r["closed_at"],
        $duration,
        $r["status"]
    ]);
}

fclose($output);
exit;
?>
