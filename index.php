<?php require 'config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>ITSM Dashboard IT SUPPORT DAOP 1</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<style>
#live-clock { 
    color: #fff !important;
    font-weight: 700;
    font-size: .90rem;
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

    <div class="fs-5 fw-bold text-white">ITSM Dashboard IT SUPPORT DAOP 1</div>

    <!-- LOGO TENGAH -->
    <div class="d-flex justify-content-center align-items-center flex-grow-1">
        <img src="assets/img/minilogo1.png" class="toplogo mx-2">
        <img src="assets/img/minilogo2.png" class="toplogo mx-2">
        <img src="assets/img/minilogo3.png" class="toplogo mx-2">
    </div>

    <div class="d-flex align-items-center gap-2">
        <div id="live-clock" class="me-2"></div>
        <a href="create_ticket.php" class="btn btn-light btn-sm">+ Create</a>
        <a href="export_data.php" class="btn btn-outline-light btn-sm">Export Data</a>
        <button onclick="loadDash()" class="btn btn-info btn-sm">Refresh</button>
    </div>
</div>


<div class="container py-3">

<!-- FILTERS -->
<div class="card p-3 mb-3">
    <div class="row g-2">

        <div class="col-md-3">
            <input id="searchInput" type="text" class="form-control" placeholder="Search Ticket Number, Title, PIC...">
        </div>

        <div class="col-md-2">
            <select id="filterStatus" class="form-select">
                <option value="">All Status</option>
                <option value="open">Open</option>
                <option value="closed">Closed</option>
            </select>
        </div>

        <div class="col-md-2">
            <select id="filterCategory" class="form-select">
                <option value="">All Category</option>
                <option value="INC">INC</option>
                <option value="SRV">SRV</option>
            </select>
        </div>

        <div class="col-md-2">
            <select id="filterPic" class="form-select">
                <option value="">All PIC</option>
            </select>
        </div>

        <div class="col-md-3 d-flex">
            <input id="dateFrom" type="date" class="form-control me-1">
            <input id="dateTo" type="date" class="form-control">
        </div>

        <div class="col-12 mt-2 d-flex align-items-center gap-2">

            <div>
                <small class="text-muted">Sort by:</small>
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

            <button id="applyBtn" class="btn btn-primary ms-auto">Apply</button>
            <button id="clearBtn" class="btn btn-secondary">Clear</button>

        </div>

    </div>
</div>

<!-- KPI -->
<div class="row mb-3">
    <div class="col-md-4"><div class="kpi-card"><small>Open</small><h3 id="kpi-open">0</h3></div></div>
    <div class="col-md-4"><div class="kpi-card"><small>Closed</small><h3 id="kpi-closed">0</h3></div></div>
    <div class="col-md-4"><div class="kpi-card"><small>Total</small><h3 id="kpi-total">0</h3></div></div>
</div>

<!-- VIEW MODE -->
<div class="mb-3 view-toggle">
    <input type="radio" id="cardView" name="view" value="card" checked> 
    <label for="cardView">Card View</label>

    <input type="radio" id="tableView" name="view" value="table" class="ms-3"> 
    <label for="tableView">Table View</label>
</div>

<!-- OPEN -->
<div class="card p-3 mb-3 card-box">
    <h5>Open Tickets</h5>
    <div id="open-list"></div>
</div>

<!-- CLOSED -->
<div class="card p-3 mb-5 card-box">
    <h5>Closed Tickets</h5>
    <div id="closed-list"></div>
</div>


</div><!-- container -->

<script>
/* CLOCK */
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
    axios.get("api.php?action=list", { params:buildParams() })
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

        render(open,closed);
    });
}

/* RENDER */
function render(open,closed){
    const mode=document.querySelector("input[name=view]:checked").value;
    if(mode==="card") renderCard(open,closed);
    else renderTable(open,closed);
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
        <div class="ticket-box">
            <b>
                <span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span>
                ${r.ticket_number} - ${r.title}
            </b><br>
            <small class="fw-bold">PIC: ${r.pic} | Created: ${r.created_at}</small><br>
            <small class="text-primary">Durasi: ${d}</small><br>

            <button onclick="closeNow(${r.id})" class="btn btn-success btn-sm mt-2">Close Now</button>
            <a href="edit_ticket.php?id=${r.id}" class="btn btn-warning btn-sm mt-2">Edit</a>
            <button onclick="deleteTicket(${r.id})" class="btn btn-danger btn-sm mt-2">Delete</button>
        </div>`;
    }).join("");

    document.getElementById("closed-list").innerHTML = closed.map(r=>{
        const d=formatDuration(new Date(r.closed_at)-new Date(r.created_at));
        return `
        <div class="ticket-box">
            <b>
                <span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span>
                ${r.ticket_number} - ${r.title}
            </b><br>
            <small class="fw-bold">PIC: ${r.pic} | Closed: ${r.closed_at}</small><br>
            <small class="text-success">Durasi: ${d}</small><br>

            <a href="edit_ticket.php?id=${r.id}" class="btn btn-warning btn-sm mt-2">Edit</a>
            <button onclick="deleteTicket(${r.id})" class="btn btn-danger btn-sm mt-2">Delete</button>
        </div>`;
    }).join("");
}

/* TABLE VIEW */
function renderTable(open,closed){
    document.getElementById("open-list").innerHTML = `
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kategori</th>
                <th>Tiket ID</th>
                <th>Title</th>
                <th>PIC</th>
                <th>Created</th>
                <th>Durasi</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            ${open.map((r,i)=>{
                const d=formatDuration(new Date()-new Date(r.created_at));
                return `
                <tr>
                    <td>${i+1}</td>
                    <td><span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span></td>
                    <td>${r.ticket_number}</td>
                    <td>${r.title}</td>
                    <td>${r.pic}</td>
                    <td>${r.created_at}</td>
                    <td>${d}</td>
                    <td>
                        <button onclick="closeNow(${r.id})" class="btn btn-success btn-sm">Close</button>
                        <a href="edit_ticket.php?id=${r.id}" class="btn btn-warning btn-sm">Edit</a>
                        <button onclick="deleteTicket(${r.id})" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>`;
            }).join("")}
        </tbody>
    </table>`;

    document.getElementById("closed-list").innerHTML = `
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kategori</th>
                <th>Tiket ID</th>
                <th>Title</th>
                <th>PIC</th>
                <th>Created</th>
                <th>Closed</th>
                <th>Durasi</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            ${closed.map((r,i)=>{
                const d=formatDuration(new Date(r.closed_at)-new Date(r.created_at));
                return `
                <tr>
                    <td>${i+1}</td>
                    <td><span class="${r.category==="INC"?"badge-inc":"badge-srv"}">${r.category}</span></td>
                    <td>${r.ticket_number}</td>
                    <td>${r.title}</td>
                    <td>${r.pic}</td>
                    <td>${r.created_at}</td>
                    <td>${r.closed_at}</td>
                    <td>${d}</td>
                    <td>
                        <a href="edit_ticket.php?id=${r.id}" class="btn btn-warning btn-sm">Edit</a>
                        <button onclick="deleteTicket(${r.id})" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>`;
            }).join("")}
        </tbody>
    </table>`;
}

function closeNow(id){
    let fd=new FormData();
    fd.append("id",id);
    axios.post("api.php?action=close_now", fd).then(()=>loadDash());
}

function deleteTicket(id){
    if(!confirm("Yakin hapus tiket?")) return;
    let fd=new FormData();
    fd.append("id",id);
    axios.post("api.php?action=delete", fd).then(()=>loadDash());
}

/* EVENTS */
applyBtn.onclick=()=>loadDash();
clearBtn.onclick=()=>{
    searchInput.value="";
    filterStatus.value="";
    filterCategory.value="";
    filterPic.value="";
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
