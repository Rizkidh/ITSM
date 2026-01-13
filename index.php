<?php require 'config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ITSM Dashboard IT SUPPORT DAOP 1</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
#live-clock { 
    color: #fff !important;
    font-weight: 500;
    font-size: 0.75rem;
    white-space: nowrap;
}
.toplogo {
    height: 26px;
    opacity: 0.9;
}
</style>

</head>
<body>

<!-- BACKGROUND -->
<div class="bg-logo"></div>

<!-- TOPBAR -->
<div class="topbar">

    <!-- LEFT: LOGO KAI -->
    <div class="d-flex align-items-center flex-1" style="min-width: 80px;">
        <div class="bg-white p-2 rounded shadow-sm d-flex align-items-center justify-content-center" style="height: 45px; width: 80px;">
            <img src="assets/img/minilogo1.png" style="height: 30px; width: auto;">
        </div>
    </div>

    <!-- CENTER: JUDUL -->
    <div class="flex-grow-1 text-center px-1">
        <div class="fs-4 fw-bold text-white text-uppercase letter-spacing-1 topbar-title-text">ITSM Dashboard IT SUPPORT DAOP 1</div>
    </div>

    <!-- RIGHT: TOOLS -->
    <div class="d-flex align-items-center justify-content-end gap-1 gap-md-2 flex-1" style="min-width: 150px;">
        <div id="live-clock" class="me-1 me-md-2"></div>
        <a href="create_ticket.php" class="btn btn-light btn-sm fw-bold btn-resp">
            <i class="bi bi-plus-lg"></i> <span class="d-none d-md-inline">Create</span>
        </a>
        <a href="export_data.php" class="btn btn-success btn-sm fw-bold text-white btn-resp">
            <i class="bi bi-download"></i> <span class="d-none d-md-inline">Export</span>
        </a>
        <button onclick="loadDash()" class="btn btn-info btn-sm text-white fw-bold btn-resp">
            <i class="bi bi-arrow-clockwise"></i> <span class="d-none d-md-inline">Refresh</span>
        </button>
    </div>
</div>


<div class="container-fluid py-3 px-lg-5">

<!-- FILTERS -->
<div class="card p-3 mb-3">
    <div class="row g-3">
        <div class="col-12 col-md-3">
            <small class="text-muted">Search:</small>
            <input id="searchInput" class="form-control" placeholder="Search Ticket Number, Title, PIC...">
        </div>
        <div class="col-6 col-md-2">
            <small class="text-muted">Status:</small>
            <select id="filterStatus" class="form-select">
                <option value="">All Status</option>
                <option value="open">Open</option>
                <option value="closed">Closed</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <small class="text-muted">Category:</small>
            <select id="filterCategory" class="form-select">
                <option value="">All Category</option>
                <option value="INC">INC</option>
                <option value="SRV">SRV</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <small class="text-muted">PIC:</small>
            <select id="filterPic" class="form-select">
                <option value="">All PIC</option>
                <option value="Agent Test">Agent Test</option>
                <!-- Add more PICs if dynamic -->
            </select>
        </div>
        <div class="col-12 col-md-3">
            <small class="text-muted">Period:</small>
            <div class="d-flex gap-1">
                <input type="date" id="dateFrom" class="form-control">
                <input type="date" id="dateTo" class="form-control">
            </div>
        </div>
        <div class="col-12 col-md-12 d-flex flex-wrap gap-2">
            <div>
                <small class="text-muted">Sort By:</small>
                <select id="sortBy" class="form-select">
                    <option value="created_at">Created At</option>
                    <option value="closed_at">Closed At</option>
                    <option value="ticket_number">Nomor Ticket</option>
                </select>
            </div>

            <div>
                <small class="text-muted">Direction:</small>
                <select id="sortDir" class="form-select">
                    <option value="DESC">DESC</option>
                    <option value="ASC">ASC</option>
                </select>
            </div>

            <div class="ms-auto d-flex gap-2 align-items-end">
                <button id="applyBtn" class="btn btn-primary">Apply</button>
                <button id="clearBtn" class="btn btn-secondary">Clear</button>
            </div>
        </div>
    </div>
</div>

<!-- KPI -->
<div class="row mb-3 g-3">
    <div class="col-12 col-md-4"><div class="kpi-card"><small>Open</small><h3 id="kpi-open">0</h3></div></div>
    <div class="col-12 col-md-4"><div class="kpi-card"><small>Closed</small><h3 id="kpi-closed">0</h3></div></div>
    <div class="col-12 col-md-4"><div class="kpi-card"><small>Total</small><h3 id="kpi-total">0</h3></div></div>
</div>

<!-- VIEW MODE -->
<div class="mb-3 view-toggle">
    <input type="radio" id="cardView" name="view" value="card" checked> 
    <label for="cardView">Card View</label>

    <input type="radio" id="tableView" name="view" value="table" class="ms-3"> 
    <label for="tableView">Table View</label>
</div>

<!-- TICKETS AREA -->
<div class="row">
    <!-- OPEN -->
    <div class="col-md-6">
        <div class="card p-3 mb-3 card-box">
            <h5 class="fw-bold text-primary mb-3">Open Tickets</h5>
            <div id="open-list"></div>
            <div id="open-pagination" class="pagination-container" style="display:none;"></div>
        </div>
    </div>

    <!-- CLOSED -->
    <div class="col-md-6">
        <div class="card p-3 mb-5 card-box">
            <h5 class="fw-bold text-success mb-3">Closed Tickets</h5>
            <div id="closed-list"></div>
            <div id="closed-pagination" class="pagination-container" style="display:none;"></div>
        </div>
    </div>
</div>


</div><!-- container -->

<script>
/* CLOCK */
let allOpen = [];
let allClosed = [];
let pageOpen = 1;
let pageClosed = 1;
const perPage = 5;

function updateClock(){
    const d = new Date();
    document.getElementById("live-clock").innerText =
        d.toLocaleDateString("id-ID",{weekday:"long",year:"numeric",month:"long",day:"numeric"}) +
        " — " +
        d.toLocaleTimeString("id-ID");
}
setInterval(updateClock, 1000);
updateClock();

/* PARAM BUILDER */
function buildParams(){
    const p={};
    if(searchInput.value.trim()) p.search=searchInput.value.trim();
    if(filterStatus.value) p.status=filterStatus.value;
    if(filterCategory.value) p.category=filterCategory.value;
    if(filterPic.value) p.pic=filterPic.value;
    if(dateFrom.value) p.date_from=dateFrom.value;
    if(dateTo.value) p.date_to=dateTo.value;
    p.sort_by = sortBy.value;
    p.sort_dir = sortDir.value;
    return p;
}

/* LOAD DASHBOARD */
function loadDash(){
    const params = buildParams();
    params._t = new Date().getTime(); // Prevent caching on Safari/iPhone
    axios.get("api.php?action=list", { params:params })
    .then(res=>{
        const rows = res.data || [];
        const open = rows.filter(r => !r.closed_at);
        const closed = rows.filter(r => r.closed_at);

        document.getElementById("kpi-open").innerText = open.length;
        document.getElementById("kpi-closed").innerText = closed.length;
        document.getElementById("kpi-total").innerText = rows.length;

        /* PIC LIST */
        const picList=[...new Set(rows.map(r=>r.pic).filter(Boolean))].sort();
        filterPic.innerHTML='<option value="">All PIC</option>';
        picList.forEach(v=>{
            let o=document.createElement("option");
            o.value=v; o.innerText=v;
            filterPic.appendChild(o);
        });

        allOpen = open;
        allClosed = closed;
        pageOpen = 1;
        pageClosed = 1;
        render();
    });
}

/* RENDER */
function render(){
    const mode=document.querySelector("input[name=view]:checked").value;
    
    // Paginate Open
    const startOpen = (pageOpen - 1) * perPage;
    const paginatedOpen = allOpen.slice(startOpen, startOpen + perPage);
    
    // Paginate Closed
    const startClosed = (pageClosed - 1) * perPage;
    const paginatedClosed = allClosed.slice(startClosed, startClosed + perPage);

    if(mode==="card") {
        renderCard(paginatedOpen, paginatedClosed);
    } else {
        renderTable(paginatedOpen, paginatedClosed);
    }

    renderPaginationControls('open', allOpen.length, pageOpen);
    renderPaginationControls('closed', allClosed.length, pageClosed);
}

function renderPaginationControls(type, total, current) {
    const totalPages = Math.ceil(total / perPage);
    const container = document.getElementById(type + '-pagination');
    
    if (totalPages <= 1) {
        container.style.display = 'none';
        return;
    }
    
    container.style.display = 'flex';
    container.innerHTML = `
        <button class="pagination-btn" ${current === 1 ? 'disabled' : ''} onclick="changePage('${type}', ${current - 1})">Prev</button>
        <span class="pagination-info">Page ${current} of ${totalPages}</span>
        <button class="pagination-btn" ${current === totalPages ? 'disabled' : ''} onclick="changePage('${type}', ${current + 1})">Next</button>
    `;
}

function changePage(type, newPage) {
    if (type === 'open') pageOpen = newPage;
    else pageClosed = newPage;
    render();
}

/* FORMAT DURASI */
function formatDuration(ms){
    let s=Math.floor(ms/1000),
        m=Math.floor(s/60),
        h=Math.floor(m/60),
        d=Math.floor(h/24);

    s%=60; m%=60; h%=24;

    let out="";
    if(d) out+=d+" hari ";
    if(h) out+=h+" jam ";
    if(m) out+=m+" menit ";
    return out || "0 menit";
}

/* CARD VIEW */
function renderCard(open,closed){

    /* FIXED — gunakan getElementById, bukan open-list.innerHTML !!! */
    document.getElementById("open-list").innerHTML = open.map(r=>{
        const d=formatDuration(new Date()-new Date(r.created_at));
        return `
        <div class="ticket-box" onclick="location.href='detail_ticket.php?id=${r.id}'" style="cursor:pointer;">
            <b>
                <span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span>
                ${r.ticket_number} - ${r.title}
            </b><br>
            <small class="fw-bold">PIC: ${r.pic} | Created: ${r.created_at}</small><br>
            <small class="text-primary">Durasi: ${d}</small><br>

            <button onclick="event.stopPropagation(); closeNow(${r.id})" class="btn btn-success btn-sm mt-2">Close Now</button>
            <a href="edit_ticket.php?id=${r.id}" onclick="event.stopPropagation()" class="btn btn-warning btn-sm mt-2">Edit</a>
            <button onclick="event.stopPropagation(); deleteTicket(${r.id})" class="btn btn-danger btn-sm mt-2">Delete</button>
        </div>`;
    }).join("");

    document.getElementById("closed-list").innerHTML = closed.map(r=>{
        const d=formatDuration(new Date(r.closed_at)-new Date(r.created_at));
        return `
        <div class="ticket-box" onclick="location.href='detail_ticket.php?id=${r.id}'" style="cursor:pointer;">
            <b>
                <span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span>
                ${r.ticket_number} - ${r.title}
            </b><br>
            <small class="fw-bold">PIC: ${r.pic} | Closed: ${r.closed_at}</small><br>
            <small class="text-success">Durasi: ${d}</small><br>

            <a href="edit_ticket.php?id=${r.id}" onclick="event.stopPropagation()" class="btn btn-warning btn-sm mt-2">Edit</a>
            <button onclick="event.stopPropagation(); deleteTicket(${r.id})" class="btn btn-danger btn-sm mt-2">Delete</button>
        </div>`;
    }).join("");
}

/* TABLE VIEW */
function renderTable(open,closed){
    document.getElementById("open-list").innerHTML = `
    <div class="table-responsive">
        <table class="table table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cat</th>
                    <th>Ticket</th>
                    <th>Title</th>
                    <th>PIC</th>
                    <th>Created</th>
                    <th>Dur</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                ${open.map((r,i)=>{
                    const d=formatDuration(new Date()-new Date(r.created_at));
                    return `
                    <tr onclick="location.href='detail_ticket.php?id=${r.id}'" style="cursor:pointer;">
                        <td data-label="No">${i+1}</td>
                        <td data-label="Cat"><span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span></td>
                        <td data-label="Ticket" class="fw-bold text-nowrap">${r.ticket_number}</td>
                        <td data-label="Title">${r.title}</td>
                        <td data-label="PIC">${r.pic}</td>
                        <td data-label="Created" class="text-nowrap">${r.created_at}</td>
                        <td data-label="Dur" class="text-primary">${d}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button onclick="event.stopPropagation(); closeNow(${r.id})" class="btn btn-success btn-sm" title="Close"><i class="bi bi-check-circle"></i> Close</button>
                                <a href="edit_ticket.php?id=${r.id}" onclick="event.stopPropagation()" class="btn btn-warning btn-sm" title="Edit">Edit</a>
                                <button onclick="event.stopPropagation(); deleteTicket(${r.id})" class="btn btn-danger btn-sm" title="Delete">Del</button>
                            </div>
                        </td>
                    </tr>`;
                }).join("")}
            </tbody>
        </table>
    </div>`;

    document.getElementById("closed-list").innerHTML = `
    <div class="table-responsive">
        <table class="table table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cat</th>
                    <th>Ticket</th>
                    <th>Title</th>
                    <th>PIC</th>
                    <th>Created</th>
                    <th>Closed</th>
                    <th>Dur</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                ${closed.map((r,i)=>{
                    const d=formatDuration(new Date(r.closed_at)-new Date(r.created_at));
                    return `
                    <tr onclick="location.href='detail_ticket.php?id=${r.id}'" style="cursor:pointer;">
                        <td data-label="No">${i+1}</td>
                        <td data-label="Cat"><span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span></td>
                        <td data-label="Ticket" class="fw-bold text-nowrap">${r.ticket_number}</td>
                        <td data-label="Title">${r.title}</td>
                        <td data-label="PIC">${r.pic}</td>
                        <td data-label="Created" class="text-nowrap">${r.created_at}</td>
                        <td data-label="Closed" class="text-nowrap">${r.closed_at}</td>
                        <td data-label="Dur" class="text-success small fw-bold">${d}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="edit_ticket.php?id=${r.id}" onclick="event.stopPropagation()" class="btn btn-warning btn-sm">Edit</a>
                                <button onclick="event.stopPropagation(); deleteTicket(${r.id})" class="btn btn-danger btn-sm">Del</button>
                            </div>
                        </td>
                    </tr>`;
                }).join("")}
            </tbody>
        </table>
    </div>`;
}

function closeNow(id){
    Swal.fire({
        title: 'Tutup Tiket?',
        text: "Anda akan menutup tiket ini sekarang!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Tutup!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            axios.post("api.php?action=close_now&id=" + id, { id: id }).then(res => {
                if(res.data.ok){
                    Swal.fire('Berhasil!', 'Tiket telah ditutup.', 'success').then(() => loadDash());
                } else {
                    Swal.fire('Gagal!', 'Terjadi kesalahan.', 'error');
                }
            });
        }
    });
}

function deleteTicket(id){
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
                if(res.data.ok){
                    Swal.fire('Terhapus!', 'Tiket telah dihapus.', 'success').then(() => loadDash());
                } else {
                    Swal.fire('Gagal!', 'Terjadi kesalahan.', 'error');
                }
            });
        }
    });
}

/* EVENTS */
applyBtn.onclick=()=>loadDash();
clearBtn.onclick=()=>{
    searchInput.value="";
    filterStatus.value="";
    filterStatus.selectedIndex = 0; // Force reset index
    filterCategory.value="";
    filterCategory.selectedIndex = 0; // Force reset index
    filterPic.value="";
    filterPic.selectedIndex = 0; // Force reset index
    dateFrom.value="";
    dateTo.value="";
    sortBy.value="created_at";
    sortDir.value="DESC";
    loadDash();
};

searchInput.oninput=()=>setTimeout(loadDash,300);
cardView.onchange=loadDash;
tableView.onchange=loadDash;

loadDash();
setInterval(loadDash,300000);
</script>

</body>
</html>
