<?php
require "config.php";

$id = $_GET["id"] ?? null;
if (!$id) { die("Invalid ID"); }

$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) { die("Ticket Not Found"); }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Ticket</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

</head>
<body class="p-4">

<h3>Edit Ticket</h3>

<div class="card p-3">

    <input type="hidden" id="id" value="<?= $data['id'] ?>">

    <div class="mb-2">
        <label>Nomor Tiket</label>
        <input id="ticket_number" class="form-control" value="<?= $data['ticket_number'] ?>">
    </div>

    <div class="mb-2">
        <label>Kategori</label>
        <select id="category" class="form-select">
            <option value="INC" <?= $data['category']=="INC"?"selected":"" ?>>INC</option>
            <option value="SRV" <?= $data['category']=="SRV"?"selected":"" ?>>SRV</option>
        </select>
    </div>

    <div class="mb-2">
        <label>Title</label>
        <input id="title" class="form-control" value="<?= $data['title'] ?>">
    </div>

    <div class="mb-2">
        <label>Description</label>
        <textarea id="description" class="form-control"><?= $data['description'] ?></textarea>
    </div>

    <div class="mb-2">
        <label>PIC</label>
        <input id="pic" class="form-control" value="<?= $data['pic'] ?>">
    </div>

    <div class="mb-2">
        <label>Created At</label>
        <input type="datetime-local" id="created_at"
               value="<?= date('Y-m-d\TH:i', strtotime($data['created_at'])) ?>"
               class="form-control">
    </div>

    <div class="mb-2">
        <label>Closed At</label>
        <input type="datetime-local" id="closed_at"
               value="<?= $data['closed_at'] ? date('Y-m-d\TH:i', strtotime($data['closed_at'])) : '' ?>"
               class="form-control">
    </div>

    <button onclick="saveEdit()" class="btn btn-primary">Save</button>
    <a href="index.php" class="btn btn-secondary">Back</a>

</div>

<script>
function saveEdit(){
    let fd=new FormData();
    fd.append("id", id.value);
    fd.append("ticket_number", ticket_number.value);
    fd.append("category", category.value);
    fd.append("title", title.value);
    fd.append("description", description.value);
    fd.append("pic", pic.value);
    fd.append("created_at", created_at.value);
    fd.append("closed_at", closed_at.value);

    axios.post("api.php?action=update", fd).then(res=>{
        if(res.data.ok){
            alert("Ticket Updated!");
            window.location = "index.php";
        } else {
            alert(JSON.stringify(res.data));
        }
    });
}
</script>

</body>
</html>
