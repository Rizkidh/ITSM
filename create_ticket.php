<?php require "config.php"; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Create Ticket</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

</head>
<body class="p-4">

<h3>Create Ticket</h3>

<div class="card p-3">

    <div class="mb-2">
        <label>Nomor Ticket (opsional)</label>
        <input id="ticket_number" class="form-control" placeholder="Biarkan kosong untuk auto-generate TKT-xxxx">
    </div>

    <div class="mb-2">
        <label>Kategori</label>
        <select id="category" class="form-select">
            <option value="INC">INC</option>
            <option value="SRV">SRV</option>
        </select>
    </div>

    <div class="mb-2">
        <label>Title</label>
        <input id="title" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Description</label>
        <textarea id="description" class="form-control"></textarea>
    </div>

    <div class="mb-2">
        <label>PIC</label>
        <input id="pic" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Created At</label>
        <input type="datetime-local" id="created_at" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Closed At (opsional)</label>
        <input type="datetime-local" id="closed_at" class="form-control">
    </div>

    <button onclick="saveTicket()" class="btn btn-primary">Create Ticket</button>
    <a href="index.php" class="btn btn-secondary">Back</a>

</div>

<script>
function saveTicket(){
    let fd=new FormData();
    fd.append("ticket_number", ticket_number.value);
    fd.append("category", category.value);
    fd.append("title", title.value);
    fd.append("description", description.value);
    fd.append("pic", pic.value);
    fd.append("created_at", created_at.value);
    fd.append("closed_at", closed_at.value);

    axios.post("api.php?action=create", fd).then(res=>{
        if(res.data.ok){
            alert("Ticket Created!");
            window.location = "index.php";
        } else {
            alert("Error: " + JSON.stringify(res.data));
        }
    });
}
</script>

</body>
</html>
