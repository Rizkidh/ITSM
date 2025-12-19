<?php require "config.php"; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Export Data Ticket</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h3 class="mb-3">Export Data Ticket</h3>

<div class="card p-3" style="max-width:550px;">
    <form method="get" action="export_result.php">

        <label class="fw-bold mb-1">Pilih Mode Export</label>
        <select name="mode" id="mode" class="form-select mb-3" onchange="showModeInput()">
            <option value="daily">Harian</option>
            <option value="weekly">Mingguan</option>
            <option value="monthly">Bulanan</option>
            <option value="yearly">Tahunan</option>
        </select>

        <!-- DAILY -->
        <div id="dailyBox" class="modeBox">
            <label>Tanggal:</label>
            <input type="date" name="date" class="form-control mb-3" required>
        </div>

        <!-- WEEKLY -->
        <div id="weeklyBox" class="modeBox d-none">
            <label>Minggu (Format: 2025-W05):</label>
            <input type="week" name="week" class="form-control mb-3">
        </div>

        <!-- MONTHLY -->
        <div id="monthlyBox" class="modeBox d-none">
            <label>Bulan:</label>
            <select name="month" class="form-select mb-2">
                <?php for($m=1;$m<=12;$m++) echo "<option value='$m'>$m</option>"; ?>
            </select>
            <label>Tahun:</label>
            <input type="number" name="year" class="form-control mb-3" value="<?=date('Y')?>">
        </div>

        <!-- YEARLY -->
        <div id="yearlyBox" class="modeBox d-none">
            <label>Tahun:</label>
            <input type="number" name="year" class="form-control mb-3" value="<?=date('Y')?>">
        </div>

        <button class="btn btn-primary">Export</button>
        <a href="index.php" class="btn btn-secondary">Back</a>

    </form>
</div>

<script>
function showModeInput(){
    document.querySelectorAll(".modeBox").forEach(e=>e.classList.add("d-none"));

    let mode = document.getElementById("mode").value;

    if (mode === "daily") document.getElementById("dailyBox").classList.remove("d-none");
    if (mode === "weekly") document.getElementById("weeklyBox").classList.remove("d-none");
    if (mode === "monthly") document.getElementById("monthlyBox").classList.remove("d-none");
    if (mode === "yearly") document.getElementById("yearlyBox").classList.remove("d-none");
}
showModeInput();
</script>

</body>
</html>
