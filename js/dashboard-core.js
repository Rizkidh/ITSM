/* ================================ */
/* Helper: Format Durasi */
/* ================================ */
function formatDuration(ms){
    let s=Math.floor(ms/1000),
        m=Math.floor(s/60),
        h=Math.floor(m/60),
        d=Math.floor(h/24);

    s%=60; m%=60; h%=24;

    let out="";
    if(d) out += d + " hari ";
    if(h) out += h + " jam ";
    if(m) out += m + " menit ";
    return out || "0 menit";
}

/* ================================ */
/* Live Clock */
/* ================================ */
function updateClock(){
    const el=document.getElementById("live-clock");
    const d=new Date();
    el.innerText=
        d.toLocaleDateString("id-ID",{weekday:"long",year:"numeric",month:"long",day:"numeric"})+
        " — "+
        d.toLocaleTimeString("id-ID");
}
setInterval(updateClock,1000);
updateClock();

/* ================================ */
/* Build Parameters for API */
/* ================================ */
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

/* ================================ */
/* LOAD DASHBOARD */
/* ================================ */
function loadDash(){
    axios.get("api.php?action=list",{params:buildParams()})
    .then(res=>{
        const rows=res.data || [];

        const open = rows.filter(r => !r.closed_at);
        const closed = rows.filter(r => r.closed_at);

        // KPI
        document.getElementById("kpi-open").innerText  = open.length;
        document.getElementById("kpi-closed").innerText = closed.length;
        document.getElementById("kpi-total").innerText = rows.length;

        // PIC List
        const piclist=[...new Set(rows.map(r=>r.pic).filter(Boolean))].sort();
        document.getElementById("filterPic").innerHTML='<option value="">All PIC</option>';
        piclist.forEach(p=>{
            let opt=document.createElement("option");
            opt.value=p;
            opt.innerText=p;
            document.getElementById("filterPic").appendChild(opt);
        });

        render(open,closed);
    });
}

/* ================================ */
/* RENDER */
/* ================================ */
function render(open,closed){
    const view=document.querySelector("input[name=view]:checked").value;
    if(view==="card") renderCard(open,closed);
    else renderTable(open,closed);
}

/* ================================ */
/* CARD VIEW */
/* ================================ */
function renderCard(open,closed){

    document.getElementById("open-list").innerHTML = open.map(r=>{
        const d=formatDuration(new Date()-new Date(r.created_at));

        return `
        <div class="ticket-box">
            <b>
                <span class="${r.category === 'INC' ? 'badge-inc' : 'badge-srv'}">${r.category}</span>
                ${r.ticket_number} - ${r.title}
            </b><br>
            <small>PIC: ${r.pic} | Created: ${r.created_at}</small><br>
            <small class="text-primary">Durasi: ${d}</small><br>

            <button onclick="closeNow(${r.id})" class="btn btn-success btn-sm mt-2">Close Now</button>
            <a href="edit_ticket.php?id=${r.id}" class="btn btn-warning btn-sm mt-2">Edit</a>
            <button onclick="deleteTicket(${r.id})" class="btn btn-danger btn-sm mt-2">Delete</button>
        </div>
        `;
    }).join("");

    document.getElementById("closed-list").innerHTML = closed.map(r=>{
        const d=formatDuration(new Date(r.closed_at)-new Date(r.created_at));

        return `
        <div class="ticket-box">
            <b>
                <span class="${r.category === 'INC' ? 'badge-inc' : 'badge-srv'}">${r.category}</span>
                ${r.ticket_number} - ${r.title}
            </b><br>
            <small>PIC: ${r.pic} | Closed: ${r.closed_at}</small><br>
            <small class="text-success">Durasi: ${d}</small><br>

            <a href="edit_ticket.php?id=${r.id}" class="btn btn-warning btn-sm mt-2">Edit</a>
            <button onclick="deleteTicket(${r.id})" class="btn btn-danger btn-sm mt-2">Delete</button>
        </div>
        `;
    }).join("");
}

/* ================================ */
/* TABLE VIEW */
/* ================================ */
function renderTable(open,closed){

    /* OPEN TABLE */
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
                const d = formatDuration(new Date() - new Date(r.created_at));
                return `
                <tr>
                    <td>${i+1}</td>
                    <td><span class="${r.category === 'INC' ? 'badge-inc' : 'badge-srv'}">${r.category}</span></td>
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
    </table>
    `;

    /* CLOSED TABLE */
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
                const d = formatDuration(new Date(r.closed_at) - new Date(r.created_at));
                return `
                <tr>
                    <td>${i+1}</td>
                    <td><span class="${r.category === 'INC' ? 'badge-inc' : 'badge-srv'}">${r.category}</span></td>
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
    </table>
    `;
}

/* ================================ */
/* ACTION BUTTONS */
/* ================================ */
function closeNow(id){
    let fd=new FormData();
    fd.append("id",id);

    axios.post("api.php?action=close_now",fd).then(()=>{
        loadDash();
    });
}

function deleteTicket(id){
    if(!confirm("Yakin hapus tiket?")) return;

    let fd=new FormData();
    fd.append("id",id);

    axios.post("api.php?action=delete",fd).then(()=>{
        loadDash();
    });
}

/* ================================ */
/* EVENTS */
/* ================================ */
document.getElementById("applyBtn").onclick = ()=>loadDash();
document.getElementById("clearBtn").onclick = ()=>{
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

searchInput.oninput = ()=>setTimeout(loadDash,300);
cardView.onchange = loadDash;
tableView.onchange = loadDash;

/* ================================ */
/* INITIAL LOAD */
/* ================================ */
loadDash();

/* AUTO REFRESH SETIAP 5 MENIT */
setInterval(loadDash,300000);
