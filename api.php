<?php
require "config.php";
header("Content-Type: application/json; charset=utf-8");

// If $_POST is empty, try to get data from JSON body
if (empty($_POST)) {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    if (is_array($data)) {
        $_POST = array_merge($_POST, $data);
    }
}

$action = $_GET["action"] ?? ($_POST["action"] ?? "");

/* ============================================================
   CREATE TICKET — AUTO NUMBER TKT-xxxx GLOBAL TANPA RESET
============================================================ */
if ($action === "create") {

    $ticket_number = $_POST["ticket_number"] ?? "";
    $category      = $_POST["category"] ?? "INC";
    $title         = $_POST["title"] ?? "";
    $desc          = $_POST["description"] ?? "";
    $pic           = $_POST["pic"] ?? "";
    $created       = $_POST["created_at"] ?? date("Y-m-d H:i:s");
    $closed        = $_POST["closed_at"] ?: null;

    /* === AUTO-GENERATE TKT-xxxx === */
    if ($ticket_number == "") {

        $prefix = "TKT-";

        $stmt = $pdo->query("
            SELECT ticket_number
            FROM tickets
            WHERE ticket_number LIKE '{$prefix}%'
            ORDER BY CAST(SUBSTRING_INDEX(ticket_number, '-', -1) AS UNSIGNED) DESC
            LIMIT 1
        ");

        $last = $stmt->fetchColumn();

        if ($last) {
            $lastNum = intval(substr($last, strlen($prefix)));
            $num = $lastNum + 1;
        } else {
            $num = 1;
        }

        $ticket_number = $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
    /* === END AUTO NUMBER === */

    $status = $closed ? "closed" : "open";

    $stmt = $pdo->prepare("
        INSERT INTO tickets 
        (ticket_number, category, title, description, pic, created_at, closed_at, status)
        VALUES (?,?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        $ticket_number,
        $category,
        $title,
        $desc,
        $pic,
        $created,
        $closed,
        $status
    ]);

    echo json_encode(["ok" => true]);
    exit;
}

/* ============================================================
   LIST TICKETS
============================================================ */
if ($action === "list") {

    $allowedSort = ['created_at','closed_at','ticket_number','title','pic','status'];

    $sort_by = $_GET['sort_by'] ?? 'created_at';
    if (!in_array($sort_by, $allowedSort)) $sort_by = 'created_at';

    $sort_dir = strtoupper($_GET['sort_dir'] ?? 'DESC');
    if (!in_array($sort_dir, ['ASC','DESC'])) $sort_dir = 'DESC';

    $search     = trim($_GET['search'] ?? '');
    $status     = $_GET['status'] ?? '';
    $category   = $_GET['category'] ?? '';
    $pic        = $_GET['pic'] ?? '';
    $date_from  = $_GET['date_from'] ?? '';
    $date_to    = $_GET['date_to'] ?? '';

    $where = " WHERE 1=1 ";
    $params = [];

    if ($search !== "") {
        $where .= " AND (ticket_number LIKE ? OR title LIKE ? OR description LIKE ? OR pic LIKE ?) ";
        $q = "%".$search."%";
        array_push($params, $q,$q,$q,$q);
    }

    if ($status === "open" || $status === "closed") {
        $where .= " AND status = ? ";
        $params[] = $status;
    }

    if ($category !== "") {
        $where .= " AND category = ? ";
        $params[] = $category;
    }

    if ($pic !== "") {
        $where .= " AND pic = ? ";
        $params[] = $pic;
    }

    if ($date_from && $date_to) {
        $where .= " AND DATE(created_at) BETWEEN ? AND ? ";
        $params[] = $date_from;
        $params[] = $date_to;
    }

    $sql = "SELECT * FROM tickets $where ORDER BY $sort_by $sort_dir";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

/* ============================================================
   UPDATE TICKET — UNTUK HALAMAN EDIT
============================================================ */
if ($action === "update") {

    $id      = $_POST["id"] ?? null;
    $ticket  = $_POST["ticket_number"] ?? "";
    $cat     = $_POST["category"] ?? "INC";
    $title   = $_POST["title"] ?? "";
    $desc    = $_POST["description"] ?? "";
    $pic     = $_POST["pic"] ?? "";
    $created = $_POST["created_at"] ?? "";
    $closed  = $_POST["closed_at"] ?: null;

    if (!$id) {
        echo json_encode(["error" => "missing id"]);
        exit;
    }

    $status = $closed ? "closed" : "open";

    $stmt = $pdo->prepare("
        UPDATE tickets
        SET ticket_number=?, category=?, title=?, description=?, pic=?, created_at=?, closed_at=?, status=?
        WHERE id=? 
    ");

    $stmt->execute([
        $ticket,
        $cat,
        $title,
        $desc,
        $pic,
        $created,
        $closed,
        $status,
        $id
    ]);

    echo json_encode(["ok" => true]);
    exit;
}

/* ============================================================
   CLOSE NOW — WAKTU REAL-TIME SESUAI SAAT USER KLIK
============================================================ */
if ($action === "close_now") {

    $id = $_POST["id"] ?? ($_GET["id"] ?? null);

    if (!$id) {
        echo json_encode(["error"=>"missing id"]);
        exit;
    }

    // Waktu saat tombol CLOSE diklik (WIB jika timezone diset di config.php)
    $closed_at = date("Y-m-d H:i:s");

    $stmt = $pdo->prepare("
        UPDATE tickets
        SET closed_at=?, status='closed'
        WHERE id=?
    ");

    $stmt->execute([$closed_at, $id]);

    echo json_encode([
        "ok" => true,
        "closed_at" => $closed_at
    ]);
    exit;
}

/* ============================================================
   DELETE TICKET
============================================================ */
if ($action === "delete") {

    $id = $_POST["id"] ?? null;

    if (!$id) {
        echo json_encode(["error"=>"missing id"]);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM tickets WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode(["ok"=>true]);
    exit;
}

/* ============================================================
   DEFAULT
============================================================ */
echo json_encode(["error"=>"invalid action"]);
exit;

?>
