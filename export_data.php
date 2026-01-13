<?php require "config.php"; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data Ticket - ITSM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .export-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            border: 1px solid #d0d5df;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 40px auto;
        }
        .mode-option {
            transition: 0.3s;
            cursor: pointer;
        }
        .mode-option:hover {
            background: #f8fafc;
        }
    </style>
</head>

<body>
    <!-- BACKGROUND -->
    <div class="bg-logo"></div>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center flex-1">
            <div class="bg-white p-2 rounded shadow-sm d-flex align-items-center justify-content-center" style="height: 45px; width: 80px;">
                <img src="assets/img/minilogo1.png" style="height: 30px; width: auto;">
            </div>
        </div>
        <div class="flex-grow-1 text-center">
            <div class="fs-4 fw-bold text-white text-uppercase letter-spacing-1">Export Reporting</div>
        </div>
        <div class="d-flex align-items-center justify-content-end flex-1">
            <a href="index.php" class="btn btn-light btn-sm fw-bold btn-resp">
                <i class="bi bi-house-door"></i> <span class="d-none d-md-inline">Back to Dashboard</span>
                <span class="d-inline d-md-none">Back</span>
            </a>
        </div>
    </div>

    <div class="container py-5">
        <div class="export-card animate-fade-in">
            <h3 class="mb-4 fw-bold text-primary border-bottom pb-2">Export Data Ticket</h3>
            
            <?php $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"]; ?>
            <form method="get" action="export_result.php">
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Pilih Rentang Waktu (Mode Export)</label>
                    <select name="mode" id="mode" class="form-select form-select-lg shadow-sm" onchange="showModeInput()">
                        <option value="daily">Harian</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly">Bulanan</option>
                        <option value="yearly">Tahunan</option>
                    </select>
                </div>

                <!-- DAILY -->
                <div id="dailyBox" class="modeBox mb-4">
                    <label class="form-label">Pilih Tanggal:</label>
                    <input type="date" name="date" class="form-control" value="<?=date('Y-m-d')?>" required>
                </div>

                <!-- WEEKLY -->
                <div id="weeklyBox" class="modeBox mb-4 d-none">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Minggu Ke-:</label>
                            <select name="week_num" class="form-select">
                                <option value="1">Minggu 1 </option>
                                <option value="2">Minggu 2 </option>
                                <option value="3">Minggu 3 </option>
                                <option value="4">Minggu 4 </option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Bulan:</label>
                            <select name="week_month" class="form-select">
                                <?php 
                                foreach($months as $i => $name) {
                                    $val = $i + 1;
                                    $sel = ($val == date('n')) ? 'selected' : '';
                                    echo "<option value='$val' $sel>$name</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tahun:</label>
                            <input type="number" name="week_year" class="form-control" value="<?=date('Y')?>">
                        </div>
                    </div>
                </div>

                <!-- MONTHLY -->
                <div id="monthlyBox" class="modeBox mb-4 d-none">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bulan:</label>
                            <select name="month" class="form-select">
                                <?php 
                                foreach($months as $i => $name) {
                                    $val = $i + 1;
                                    $sel = ($val == date('n')) ? 'selected' : '';
                                    echo "<option value='$val' $sel>$name</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun:</label>
                            <input type="number" name="year" class="form-control" value="<?=date('Y')?>">
                        </div>
                    </div>
                </div>

                <!-- YEARLY -->
                <div id="yearlyBox" class="modeBox mb-4 d-none">
                    <label class="form-label">Tahun:</label>
                    <input type="number" name="year" class="form-control" value="<?=date('Y')?>">
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg shadow">
                        <i class="bi bi-download"></i> Generate & Download CSV
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
    function showModeInput(){
        // Hide all boxes and disable all inputs/selects inside them
        document.querySelectorAll(".modeBox").forEach(box => {
            box.classList.add("d-none");
            box.querySelectorAll("input, select").forEach(el => {
                el.disabled = true;
                el.required = false;
            });
        });

        let mode = document.getElementById("mode").value;
        let activeBox = document.getElementById(mode + "Box");

        if (activeBox) {
            activeBox.classList.remove("d-none");
            activeBox.querySelectorAll("input, select").forEach(el => {
                el.disabled = false;
                // Only set required for daily date input as an example, 
                // or just leave it for better UX
                if (mode === 'daily' || el.type === 'number') {
                    el.required = true;
                }
            });
        }
    }
    // Initialize
    showModeInput();
    </script>
</body>
</html>
