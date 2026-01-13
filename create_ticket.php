<?php require "config.php"; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Ticket - ITSM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f0f2f5; }
        .form-container {
            margin: 20px auto;
        }
        .form-card {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e1e4e8;
        }
        .form-label {
            font-weight: 700;
            color: #4a5568;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0b2a68;
            box-shadow: 0 0 0 3px rgba(11, 42, 104, 0.1);
        }
    </style>
</head>
<body>

<div class="bg-logo"></div>

<!-- TOPBAR -->
<div class="topbar mb-4">
    <div class="d-flex align-items-center flex-1" style="min-width: 100px;">
        <div class="bg-white p-2 rounded shadow-sm d-flex align-items-center justify-content-center" style="height: 45px; width: 80px;">
            <img src="assets/img/minilogo1.png" style="height: 30px; width: auto;">
        </div>
    </div>
    <div class="flex-grow-1 text-center">
        <div class="fs-4 fw-bold text-white text-uppercase letter-spacing-1">Tambah Tiket Baru</div>
    </div>
    <div class="d-flex align-items-center justify-content-end flex-1" style="min-width: 100px;">
        <a href="index.php" class="btn btn-light btn-sm fw-bold">&larr; Dashboard</a>
    </div>
</div>

<div class="container-fluid form-container px-lg-5">


    <div class="form-card">
        
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nomor Ticket</label>
                <input id="ticket_number" class="form-control" placeholder="TKT-xxxx (Auto-generate if empty)">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select id="category" class="form-select">
                    <option value="INC">Incident (INC)</option>
                    <option value="SRV">Service Request (SRV)</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Judul Masalah / Title</label>
                <input id="title" class="form-control" placeholder="Short summary of the issue" required>
            </div>

            <div class="col-12">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea id="description" class="form-control" rows="5" placeholder="Explain the problem in detail..."></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">PIC (Penanggung Jawab)</label>
                <input id="pic" class="form-control" placeholder="Name of PIC" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Created At</label>
                <div class="position-relative">
                    <input type="datetime-local" id="created_at" class="form-control pe-5" value="<?= date('Y-m-d\TH:i') ?>">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 cursor-pointer text-muted" 
                          onclick="document.getElementById('created_at').value = ''" style="cursor: pointer;">
                        <i class="bi bi-x-circle-fill"></i>
                    </span>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Closed At (Optional)</label>
                <div class="position-relative">
                    <input type="datetime-local" id="closed_at" class="form-control pe-5">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 cursor-pointer text-muted" 
                          onclick="document.getElementById('closed_at').value = ''" style="cursor: pointer;">
                        <i class="bi bi-x-circle-fill"></i>
                    </span>
                </div>
            </div>

            <div class="col-12 mt-4">
                <button onclick="saveTicket()" class="btn btn-primary w-100 py-3 fw-bold fs-5 shadow">CREATE TICKET</button>
            </div>
        </div>

    </div>

</div>

<script>
function saveTicket(){
    const titleVal = document.getElementById("title").value.trim();
    const picVal = document.getElementById("pic").value.trim();

    if(!titleVal || !picVal) {
        Swal.fire('Peringatan!', 'Judul dan PIC wajib diisi.', 'warning');
        return;
    }

    let fd=new FormData();
    fd.append("ticket_number", document.getElementById("ticket_number").value);
    fd.append("category", document.getElementById("category").value);
    fd.append("title", titleVal);
    fd.append("description", document.getElementById("description").value);
    fd.append("pic", picVal);
    fd.append("created_at", document.getElementById("created_at").value);
    fd.append("closed_at", document.getElementById("closed_at").value);

    axios.post("api.php?action=create", fd).then(res=>{
        if(res.data.ok){
            Swal.fire('Berhasil!', 'Tiket baru telah dibuat.', 'success').then(() => {
                window.location = "index.php";
            });
        } else {
            Swal.fire('Gagal!', 'Error: ' + JSON.stringify(res.data), 'error');
        }
    });
}
</script>

</body>
</html>
