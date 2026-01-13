<?php
require "config.php";

$id = $_GET["id"] ?? null;
if (!$id) { die("Invalid ID"); }

$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) { die("Ticket Not Found"); }

$is_closed = ($data['status'] === 'closed');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tiket - <?= htmlspecialchars($data['ticket_number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f0f2f5; }
    </style>
</head>
<body class="view-mode">

<div class="bg-logo"></div>

<!-- TOPBAR -->
<div class="topbar mb-4">
    <div class="d-flex align-items-center flex-1" style="min-width: 100px;">
        <div class="bg-white p-2 rounded shadow-sm d-flex align-items-center justify-content-center" style="height: 45px; width: 80px;">
            <img src="assets/img/minilogo1.png" style="height: 30px; width: auto;">
        </div>
    </div>
    <div class="flex-grow-1 text-center">
        <div class="fs-4 fw-bold text-white text-uppercase letter-spacing-1">Detail Informasi Tiket</div>
    </div>
    <div class="d-flex align-items-center justify-content-end flex-1" style="min-width: 100px;">
        <a href="index.php" class="btn btn-light btn-sm fw-bold">&larr; Dashboard</a>
    </div>
</div>

<div class="container-fluid detail-container px-lg-5">


    <div class="detail-header shadow-sm">
        <div>
            <span class="<?= $data['category']==="INC"?"badge-inc":"badge-srv" ?> mb-1"><?= $data['category'] ?></span>
            <h2 class="m-0 fw-bold text-primary"><?= htmlspecialchars($data['ticket_number']) ?></h2>
            <p class="text-muted m-0"><?= htmlspecialchars($data['title']) ?></p>
        </div>
        <div class="text-end">
            <div class="status-banner <?= $is_closed ? 'closed' : 'open' ?>">
                <?= $is_closed ? 'CLOSED' : 'OPEN' ?>
            </div>
            <?php if ($data['closed_at']): ?>
                <div class="small text-muted mt-1">Selesai pada: <?= $data['closed_at'] ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="detail-body shadow-sm">
        
        <div class="row">
            <div class="col-md-6">
                <div class="detail-label">PIC Yang Menangani</div>
                <div class="detail-value"><?= htmlspecialchars($data['pic']) ?></div>
            </div>
            <div class="col-md-6">
                <div class="detail-label">Kategori</div>
                <div class="detail-value"><?= $data['category'] ?></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="detail-label">Dibuat Pada</div>
                <div class="detail-value"><?= $data['created_at'] ?></div>
            </div>
            <div class="col-md-6">
                <div class="detail-label">Ditutup Pada</div>
                <div class="detail-value"><?= $data['closed_at'] ?: '-' ?></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="detail-label">Judul Tiket / Isu</div>
                <div class="detail-value"><?= htmlspecialchars($data['title']) ?></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="detail-label">Deskripsi Masalah</div>
                <div class="detail-desc mb-4"><?= nl2br(htmlspecialchars($data['description'])) ?></div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="edit_ticket.php?id=<?= $data['id'] ?>" class="btn btn-warning flex-fill fw-bold">
                <i class="bi bi-pencil-square"></i> Edit Tiket
            </a>
            
            <?php if (!$is_closed): ?>
                <button onclick="confirmClose(<?= $data['id'] ?>)" class="btn btn-success flex-fill fw-bold">
                    <i class="bi bi-check-circle-fill"></i> Close Now
                </button>
            <?php endif; ?>

            <button onclick="confirmDelete(<?= $data['id'] ?>)" class="btn btn-danger flex-fill fw-bold">
                <i class="bi bi-trash-fill"></i> Hapus Tiket
            </button>
        </div>
        </div>

    </div>

</div>

<script>
function confirmClose(id) {
    Swal.fire({
        title: 'Tutup Tiket?',
        text: "Status tiket akan diubah menjadi CLOSED.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Tutup Sekarang!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.post("api.php?action=close_now&id=" + id, { id: id }).then(res => {
                if (res.data.ok) {
                    Swal.fire('Berhasil!', 'Tiket telah ditutup.', 'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal!', 'Error: ' + JSON.stringify(res.data), 'error');
                }
            });
        }
    });
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus Tiket?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.post("api.php?action=delete", { id: id }).then(res => {
                if (res.data.ok) {
                    Swal.fire('Terhapus!', 'Tiket telah dihapus.', 'success').then(() => {
                        window.location = "index.php";
                    });
                } else {
                    Swal.fire('Gagal!', 'Error: ' + JSON.stringify(res.data), 'error');
                }
            });
        }
    });
}
</script>

</body>
</html>
