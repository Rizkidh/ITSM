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

    $week = $_GET["week"];
    $year = substr($week, 0, 4);
    $weekNum = substr($week, 6, 2);
    $where = "YEAR(created_at)='$year' AND WEEK(created_at,1)='$weekNum'";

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
$stmt = $pdo->query("SELECT * FROM tickets WHERE $where ORDER BY id ASC");
$rows = $stmt->fetchAll();

/* File CSV */
$filename = "ITSM_Export_" . date("Ymd_His") . ".csv";

/* Header CSV */
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=$filename");

/* Output buffer */
$output = fopen("php://output", "w");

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
