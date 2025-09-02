    <?php
    include "config.php";
    // Pilihan dropdown


session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}





$types = ["Feed", "Reels"];
$strategies = ["Branding", "Marketing", "Selling"];
$pillars = [
    "Funcional",
    "Education",
    "Creative",
    "User Experiance",
    "Call To Action",
    "How-To",
    "Entertaiment",
    "Tren Jacking",
    "Giveaway",
    "Inspiration",
    "Quest",
    "Testimoni",
    "POV",
    "Tips",
    "Edutaiment",
    "Mirroring",
    "Branding",
    "Funcional + CTA"
];
$hooks = ["FOMO", "Provokatif", "Statistik", "Emotional", "Pengetahuan", "Kontroversial", "Naratif", "Visual"];
$statuses = [
    "Proses Script atau Acc Script",
    "Proses Shooting",
    "Proses Editing",
    "Proses ACCKonten",
    "Terjadwalkan",
    "Terupload"
];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Content Plan & Analisis</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        table {
            white-space: nowrap;
            overflow-x: auto;

        }
    .sidebar {
        position: fixed; top:0; left:0; bottom:0;
        overflow-y:auto; z-index:1000;
        }
        .sidebar .brand { text-align:center; padding:10px 0; font-weight:600; border-bottom:1px solid rgba(255,255,255,.06); }
        .sidebar .menu { margin-top:12px; }
        .sidebar .menu .item { color:#e6f0f6; display:block; padding:10px 8px; text-decoration:none; border-radius:6px; }
        .sidebar .menu .item:hover { background:rgba(255,255,255,.04); color:#fff; }
        .sidebar .collapse-inner a { display:block; padding:7px 12px; color:#dff0ff; text-decoration:none; border-radius:6px; }
        .sidebar .collapse-inner a:hover { background:rgba(255,255,255,.03); }

        /* Content */
        .content { margin-left:240px; padding:20px; transition:margin-left .2s ease; }
        .sidebar.collapsed { width:72px; }
        .sidebar.collapsed + .content { margin-left:72px; }
        .sidebar.collapsed .label { display:none; }
        /* Efek hover */

.nav-link {
  margin:3px;
}

.sidebar .nav-link:hover {
    background-color: rgba(255,255,255,0.1); /* abu transparan */
    color: #0d6efd; /* biru bootstrap */
    border-radius: 6px;
    transition: all 0.2s ease-in-out;
}

/* Efek active (yang sedang diklik/terpilih) */
.sidebar .nav-link.active {
    background-color: #0d6efd; /* biru solid */
    color: #fff !important;
    font-weight: bold;
    border-radius: 6px;
}

.sidebar {
  transition: all 0.3s ease;
  width: 250px;
  min-height: 100vh;
  white-space: nowrap;
}

.sidebar.collapsed {
  width: 80px; /* mengecil */
}

/* Ketika sidebar kecil → sembunyikan teks */
.sidebar.collapsed .menu-text {
  display: none;
}

/* Atur ikon tetap rapih */
.sidebar .nav-link i {
  margin-right: 10px;
}
.sidebar.collapsed .nav-link {
  text-align: center;
}
.sidebar.collapsed .nav-link i {
  margin-right: 0;
}

#sidebarToggle {
  position: fixed;
  top: 10px;
  left: 10px;
  z-index: 1100; /* biar di atas sidebar */
}



    </style>
    </head>
    <body>

<!-- Sidebar -->
<div class="bg-dark text-white p-3 sidebar" id="sidebar">
  <button class="btn btn-dark mb-3" id="sidebarToggle">
    <i class="bi bi-list"></i>
  </button>
<br><br>
  <ul class="nav flex-column">
    <!-- Dashboard -->
    <li class="nav-item">
      <h4 class="mt-4 mb-2 menu-text" data-bs-toggle="collapse" href="#">
     Dashboard
    </h4>
    </li>

    <!-- Manajemen Konten -->
    <h4 class="mt-4 mb-2 menu-text" data-bs-toggle="collapse" href="#clients">
      Manajemen Konten
    </h4>
    <ul class="nav flex-column collapse" id="clients">
      <script>
  let clients = {};

$.post("ajax.php", {action: "getClients"}, function(res){
    clients = JSON.parse(res);

    let sidebarHtml = "";
    let no = 1;

    $.each(clients, function(table, name){
        sidebarHtml += `
        <li>
          <a href="#cl${no}" class="nav-link text-white" data-bs-toggle="collapse">
            <i class="bi bi-clipboard"></i> <span class="menu-text">${name}</span>
          </a>
          <ul id="cl${no}" class="collapse ps-3">
              <li>
                <a href="#" class="nav-link text-white client-link" data-client="${table}" data-name="${name}">
                  <i class="bi bi-clipboard"></i> <span class="menu-text">Content Plan</span>
                </a>
              </li>
              <li>
                <a href="#" class="nav-link text-white analisis-link" data-client="${table}" data-name="${name}">
                  <i class="bi bi-bar-chart-line"></i> <span class="menu-text">Analisis Konten</span>
                </a>
              </li>
              <li>
                <a href="#" class="nav-link text-white">
                  <i class="bi bi-search"></i> <span class="menu-text">Market Research</span>
                </a>
              </li>
          </ul>
        </li>
        `;
        no++;
    });

    // $(".nav.flex-column").html(sidebarHtml);
    $("#clients").html(sidebarHtml);
});

</script>
    </ul>

    <!-- Logout -->
    <li class="nav-item mt-3">
      <a class="nav-link text-white" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> <span class="menu-text">Logout</span>
      </a>
    </li>
  </ul>
</div>


  



    <!-- Content -->
    <div class="p-4 flex-fill content">
        <h2 id="sectionTitle">Pilih Menu</h2>
      

        

        
       

<!-- Filter -->
<div id="filterArea" class="mb-3" style="display:none;">
  <label>Bulan:</label>
  <select id="filterBulan">
      <option value="">Semua</option>
      <?php for($m=1;$m<=12;$m++): ?>
      <option value="<?= $m ?>"><?= $m ?></option>
      <?php endfor; ?>
  </select>

  <label>Tahun:</label>
  <select id="filterTahun">
      <option value="">Semua</option>
      <?php for($y=2020;$y<=date("Y");$y++): ?>
      <option value="<?= $y ?>"><?= $y ?></option>
      <?php endfor; ?>
  </select>

  <!-- Tambahan baru: Tanggal -->
  <label>Dari Tanggal:</label>
  <select id="filterStartDay">
      <option value="">Semua</option>
      <?php for($d=1;$d<=31;$d++): ?>
      <option value="<?= $d ?>"><?= $d ?></option>
      <?php endfor; ?>
  </select>

  <label>Sampai Tanggal:</label>
  <select id="filterEndDay">
      <option value="">Semua</option>
      <?php for($d=1;$d<=31;$d++): ?>
      <option value="<?= $d ?>"><?= $d ?></option>
      <?php endfor; ?>
  </select>

  <button id="btnFilter" class="btn btn-primary btn-sm">Filter</button>
</div>




        <!-- Tombol Tambah -->
        <button id="btnTambah" class="btn btn-success mb-3" style="display:none;" data-bs-toggle="modal" data-bs-target="#modalForm">Tambah Data</button>

        <!-- Tabel -->
        <div id="tableArea"></div>

        
        <!-- Grafik Reach & Impresi -->
<div class="accordion" id="accordionExample" style="display:none;">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        Grafik Reach & Impresi
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div id="chartArea" class="mt-4" style="display:block;">
  <div class="card">
    <div class="card-header"> Reach & Impresi Chart</div>
    <div class="card-body">
      <canvas id="reachImpresiChart" height="120"></canvas>
    </div>
  </div>
</div>

      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
       Likes Chart
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
         <div id="chartArea" class="mt-4" style="display:block;">
  <div class="card">
    <div class="card-header">Like, comment, share, saves chart</div>
    <div class="card-body">
      <canvas id="LikeCommentChart" height="120"></canvas>
    </div>
  </div>
</div>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        Followers Chart
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div id="chartArea" class="mt-4" style="display:block;">
  <div class="card">
    <div class="card-header">Followers</div>
    <div class="card-body">
      <canvas id="FollowersChart" height="120"></canvas>
    </div>
  </div>
</div></div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
       Frekuensi chart
      </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div id="chartArea" class="mt-4" style="display:block;">
  <div class="card">
    <div class="card-header">Frekuensi</div>
    <div class="card-body">
      <canvas id="FrekuensiChart" height="120"></canvas>
    </div>
  </div>
</div>
      </div>
    </div>
  </div>
</div>


    </div>
    </div>

    <!-- Modal Tambah/Edit -->
    <div class="modal fade" id="modalForm">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <form id="formData">
            <div class="modal-header"><h5 class="modal-title">Form Data</h5></div>
            <div class="modal-body">
            <input type="hidden" name="id" id="dataId">
            <input type="hidden" name="client" id="clientTable">
            <input type="hidden" name="action" id="formAction">
            
            <!-- Kolom Content Plan -->
          <!-- Kolom Content Plan -->
<div id="contentFields">

  <div class="form-group mb-2">
    <input type="text" name="judul" class="form-control" placeholder="Judul">
  </div>
  <div class="form-group mb-2">
    <input type="text" name="inspiration" class="form-control" placeholder="Inspiration">
  </div>

  <div class="form-group mb-2">
    <select name="type" class="form-control">
      <option value="">-- Pilih Type --</option>
      <?php foreach($types as $opt): ?>
        <option value="<?= $opt ?>"><?= $opt ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="form-group mb-2">
    <select name="strategy" class="form-control">
      <option value="">-- Pilih Strategy --</option>
      <?php foreach($strategies as $opt): ?>
        <option value="<?= $opt ?>"><?= $opt ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="form-group mb-2">
    <select name="pillar" class="form-control">
      <option value="">-- Pilih Pillar --</option>
      <?php foreach($pillars as $opt): ?>
        <option value="<?= $opt ?>"><?= $opt ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="form-group mb-2">
    <select name="hook" class="form-control">
      <option value="">-- Pilih Hook --</option>
      <?php foreach($hooks as $opt): ?>
        <option value="<?= $opt ?>"><?= $opt ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="form-group mb-2">
    <input type="text" name="needs" class="form-control" placeholder="Needs">
  </div>
  <div class="form-group mb-2">
    <input type="text" name="durasi" class="form-control" placeholder="Durasi">
  </div>
  <div class="form-group mb-2">
    <input type="text" name="komposisi" class="form-control" placeholder="Komposisi">
  </div>
  <div class="form-group mb-2">
    <input type="text" name="note" class="form-control" placeholder="Note">
  </div>
  <div class="form-group mb-2">
    <input type="date" name="tanggal_posting" class="form-control">
  </div>
  <div class="form-group mb-2">
    <input type="datetime-local" name="tanggal_deadline" class="form-control">
  </div>
  <div class="form-group mb-2">
    <input type="text" name="link_content" class="form-control" placeholder="Link Content">
  </div>

  <div class="form-group mb-2">
    <select name="status" class="form-control">
      <option value="">-- Pilih Status --</option>
      <?php foreach($statuses as $opt): ?>
        <option value="<?= $opt ?>"><?= $opt ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

            <!-- Kolom Analisis -->
            <div id="analisisFields" style="display:none;">
                <div class="mb-2"><input type="number" name="reach" class="form-control" placeholder="Reach"></div>
                <div class="mb-2"><input type="number" name="impresi" class="form-control" placeholder="Impresi"></div>
                <!-- <div class="mb-2"><input type="number" name="frekuensi" class="form-control" placeholder="Frekuensi"></div> -->
                <div class="mb-2"><input type="number" name="likes" class="form-control" placeholder="Likes"></div>
                <div class="mb-2"><input type="number" name="comment" class="form-control" placeholder="Comment"></div>
                <div class="mb-2"><input type="number" name="share" class="form-control" placeholder="Share"></div>
                <div class="mb-2"><input type="number" name="saves" class="form-control" placeholder="Saves"></div>
                <!-- <div class="mb-2"><input type="number" name="total_engagement" class="form-control" placeholder="Total Engagement"></div> -->
                <div class="mb-2"><input type="number" name="new_follower" class="form-control" placeholder="New Follower"></div>
            </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
        </div>
    </div>
    </div>


        <!-- Modal Check -->
<div class="modal fade" id="modalCheck" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Detail Konten</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tr><th>Judul</th><td id="checkJudul"></td></tr>
          <tr><th>Type</th><td id="checkType"></td></tr>
          <tr><th>Inspiration</th><td id="checkInspiration"></td></tr>
          <tr><th>Strategy</th><td id="checkStrategy"></td></tr>
          <tr><th>Pillar</th><td id="checkPillar"></td></tr>
          <tr><th>Hook</th><td id="checkHook"></td></tr>
          <tr><th>Needs</th><td id="checkNeeds"></td></tr>
          <tr><th>Durasi</th><td id="checkDurasi"></td></tr>
          <tr><th>Komposisi</th><td id="checkKomposisi"></td></tr>
        </table>
      </div>
    </div>
  </div>
</div>



    <script>
    let currentSection="", currentClient="";

function loadData(){
  if(currentClient==="") return;
  $.post("ajax.php", {
      action:"loadData",
      section:currentSection,
      client:currentClient,
      bulan:$("#filterBulan").val(),
      tahun:$("#filterTahun").val(),
      start_day:$("#filterStartDay").val(),
      end_day:$("#filterEndDay").val()
  }, function(res){
      $("#tableArea").html(res);
  });
}

document.getElementById("sidebarToggle").addEventListener("click", function(){
  document.querySelector(".sidebar").classList.toggle("collapsed");
});

    $(function(){
    $(".client-link").click(function(){
        currentSection="content"; 
        currentClient=$(this).data("name");
        $("#sectionTitle").text("Content Plan - "+currentClient);
        $("#filterArea, #btnTambah").show();
        $("#analisisFields").hide(); $("#contentFields").show(); $("#accordionExample").hide();
        loadData();
    });
    $(".analisis-link").click(function(){
        currentSection="analisis";
        currentClient=$(this).data("name");
        $("#sectionTitle").text("Analisis Konten - "+currentClient);
        $("#filterArea").show(); $("#btnTambah").hide();
        $("#analisisFields").show(); $("#contentFields").hide(); $("#chartArea").show(); $("#accordionExample").show();
        loadData();
    });
$("#btnFilter").click(function(){
  loadData();
  if(currentSection==="analisis" && currentClient!==""){
    loadReachImpresiChart(currentClient);
    loadLikeCommentChart(currentClient);
    loadFollowersChart(currentClient);
    loadFrekuensiChart(currentClient);
  }
});

$(document).on("click", ".sidebar .nav-link", function(){
    $(".sidebar .nav-link").removeClass("active");
    $(this).addClass("active");
});


    // Tambah
    $("#btnTambah").click(function(){
        $("#formAction").val("add");
        $("#clientTable").val(currentClient);
        $("#formData")[0].reset();
        $("#analisisFields").hide(); $("#contentFields").show();
    });

    // Submit Form
    $("#formData").submit(function(e){
        e.preventDefault();
        $.post("ajax.php", $(this).serialize(), function(){
        $("#modalForm").modal("hide");
        loadData();
        });
    });

    // Delegasi Edit / Hapus / Analisis
   $(document).on("click",".btnEdit",function(){
    let id=$(this).data("id");
    $.post("ajax.php",{action:"getData",id:id,client:currentClient},function(res){
        let data=JSON.parse(res);

        $("#formAction").val("edit");
        $("#clientTable").val(currentClient);
        $("#dataId").val(data.id);

        // untuk SELECT
        $("#formData").find("select[name]").each(function(){
            let name = $(this).attr("name");
            if(data[name] !== undefined){
                $(this).val(data[name]);
            }
        });

        // untuk INPUT & TEXTAREA
        $("#formData").find("input[name], textarea[name]").each(function(){
            let name = $(this).attr("name");
            if(data[name] !== undefined){
                // cek tipe input
                if($(this).attr("type") === "date" && data[name]){
                    // format: YYYY-MM-DD
                    $(this).val(data[name].substring(0,10));
                } 
                else if($(this).attr("type") === "datetime-local" && data[name]){
                    // format: YYYY-MM-DDTHH:MM
                    $(this).val(data[name].replace(" ", "T").substring(0,16));
                } 
                else {
                    $(this).val(data[name]);
                }
            }
        });
          $("#modalForm").modal("show");
    });
});
    $(document).on("click",".btnHapus",function(){
        if(confirm("Yakin hapus data?")){
        $.post("ajax.php",{action:"delete",id:$(this).data("id"),client:currentClient},function(){
            loadData();
        });
        }
    });
    $(document).on("click",".btnAnalisis",function(){
        let id=$(this).data("id");
        $("#formAction").val("addAnalisis");
        $("#clientTable").val(currentClient);
        $("#dataId").val(id);
        $("#formData")[0].reset();
        $("#analisisFields").show(); $("#contentFields").hide();
        $("#modalForm").modal("show");
    });
    });

    // Tombol Check
$(document).on("click", ".btnCheck", function(){
  let id = $(this).data("id");
  $.post("ajax.php", { action:"getData", id:id, client:currentClient }, function(res){
    let data = JSON.parse(res);

    // Isi data ke modal
    $("#checkJudul").text(data.judul || "-");
    $("#checkType").text(data.type || "-");
    $("#checkInspiration").text(data.inspiration || "-");
    $("#checkStrategy").text(data.strategy || "-");
    $("#checkPillar").text(data.pillar || "-");
    $("#checkHook").text(data.hook || "-");
    $("#checkNeeds").text(data.needs || "-");
    $("#checkDurasi").text(data.durasi || "-");
    $("#checkKomposisi").text(data.komposisi || "-");

    // Tampilkan modal
    $("#modalCheck").modal("show");
  });
});



    </script>




    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <!-- Reach Impresi Chart -->
  
<script>
let reachImpresiChart;

function loadReachImpresiChart(client){
  $.post("ajax.php",{
    action:"getReachImpresi",
    client:client,
    bulan: $("#filterBulan").val(),
    tahun: $("#filterTahun").val(),
    start_day: $("#filterStartDay").val(),
    end_day: $("#filterEndDay").val()
  },function(res){
    let data = JSON.parse(res);
    let labels = [], reach = [], impresi = [];

    data.forEach((item)=>{
      labels.push(item.judul);
      reach.push(item.reach);
      impresi.push(item.impresi);
    });

    let ctx = document.getElementById("reachImpresiChart").getContext("2d");
    if(reachImpresiChart) reachImpresiChart.destroy();

    reachImpresiChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
          { label: 'Reach', data: reach, backgroundColor: 'rgba(54,162,235,0.8)' },
          { label: 'Impresi', data: impresi, type:'line', borderColor:'red', borderWidth:2 }
        ]
      },
      options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
    });
  });
}




</script>

 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <!-- Like Comment Share Save -->

  <script>
let LikeCommentChart;

function loadLikeCommentChart(client){
    $.post("ajax.php",{
  action:"getLike",
  client:client,
  bulan: $("#filterBulan").val(),
  tahun: $("#filterTahun").val(),
  start_day: $("#filterStartDay").val(),
  end_day: $("#filterEndDay").val()
},function(res){
    let data = JSON.parse(res);

    let labels = [];
    let likes = [];
    let comment = [];
    let share = [];
    let saves = [];


    data.forEach((item, index)=>{
      labels.push(item.judul); // nomor urut
      likes.push(item.likes);
      comment.push(item.comment);
      share.push(item.share);
      saves.push(item.saves);
    });

    

    let ctx = document.getElementById("LikeCommentChart").getContext("2d");

    if(LikeCommentChart){ LikeCommentChart.destroy(); } // reset chart kalau sudah ada

    LikeCommentChart = new Chart(ctx, {
            type: 'bar',
            data: {
              labels: labels,
              datasets: [
                {
                  label: 'Like',
                  data: likes,
                  backgroundColor: 'rgba(54, 162, 235, 0.8)',
                  datalabels: {
                    color: 'white',
                    anchor: 'end',
                    align: 'bottom',
                    font: { weight: 'bold' }
                  }
                },
               {
                  label: 'comment',
                  data: comment,
                  backgroundColor: 'rgba(235, 54, 54, 0.8)',
                  datalabels: {
                    color: 'white',
                    anchor: 'end',
                    align: 'bottom',
                    font: { weight: 'bold' }
                  }
                },
                {
                  label: 'share',
                  data: share,
                  backgroundColor: 'rgba(223, 235, 54, 0.8)',
                  datalabels: {
                    color: 'white',
                    anchor: 'end',
                    align: 'bottom',
                    font: { weight: 'bold' }
                  }
                },
                {
                  label: 'saves',
                  data: saves,
                  backgroundColor: 'rgba(90, 235, 54, 0.8)',
                  datalabels: {
                    color: 'white',
                    anchor: 'end',
                    align: 'bottom',
                    font: { weight: 'bold' }
                  }
                },
              ]
            },
            options: {
              responsive: true,
              plugins: {
                legend: { position: 'top' },
                datalabels: { display: true }
              },
              scales: {
                y: { beginAtZero: true }
              }
            },
            plugins: [ChartDataLabels]
          });
  });
}



</script>

<!-- Followers -->
<script>
let FollowersChart;

function loadFollowersChart(client){
 $.post("ajax.php",{
  action:"getF",
  client:client,
  bulan: $("#filterBulan").val(),
  tahun: $("#filterTahun").val(),
  start_day: $("#filterStartDay").val(),
  end_day: $("#filterEndDay").val()
},function(res){
    let data = JSON.parse(res);

    let labels = [];
    let new_follower = [];

    data.forEach((item, index)=>{
      labels.push(item.judul); // nomor urut
      new_follower.push(item.new_follower);

    });

    

    let ctx = document.getElementById("FollowersChart").getContext("2d");

    if(FollowersChart){ FollowersChart.destroy(); } // reset chart kalau sudah ada

    FollowersChart = new Chart(ctx, {
            type: 'bar',
            data: {
              labels: labels,
              datasets: [
                {
                  label: 'followers',
                  data: new_follower,
                  backgroundColor: 'rgba(54, 162, 235, 0.8)',
                  datalabels: {
                    color: 'white',
                    anchor: 'end',
                    align: 'bottom',
                    font: { weight: 'bold' }
                  }
                },
              
              ]
            },
            options: {
              responsive: true,
              plugins: {
                legend: { position: 'top' },
                datalabels: { display: true }
              },
              scales: {
                y: { beginAtZero: true }
              }
            },
            plugins: [ChartDataLabels]
          });
  });
}

// contoh trigger saat klik menu analisis client

</script>

<script>
let FrekuensiChart;

function loadFrekuensiChart(client){
  $.post("ajax.php",{
  action:"getFrekuensi",
  client:client,
  bulan: $("#filterBulan").val(),
  tahun: $("#filterTahun").val(),
  start_day: $("#filterStartDay").val(),
  end_day: $("#filterEndDay").val()
},function(res){
    let data = JSON.parse(res);

    let labels = [];
    let frekuensi = [];

    data.forEach((item, index)=>{
      labels.push(item.judul); // nomor urut
      frekuensi.push(item.frekuensi);

    });

    

    let ctx = document.getElementById("FrekuensiChart").getContext("2d");

    if(FrekuensiChart){ FrekuensiChart.destroy(); } // reset chart kalau sudah ada

    FrekuensiChart = new Chart(ctx, {
            type: 'bar',
            data: {
              labels: labels,
              datasets: [
                {
                  label: 'frekuensi',
                  data: frekuensi,
                  backgroundColor: 'rgba(54, 162, 235, 0.8)',
                  datalabels: {
                    color: 'white',
                    anchor: 'end',
                    align: 'bottom',
                    font: { weight: 'bold' }
                  }
                },
              
              ]
            },
            options: {
              responsive: true,
              plugins: {
                legend: { position: 'top' },
                datalabels: { display: true }
              },
              scales: {
                y: { beginAtZero: true }
              }
            },
            plugins: [ChartDataLabels]
          });
  });
}

// contoh trigger saat klik menu analisis client
$(document).on("click",".analisis-link",function(){
  let client=$(this).data("client");
  loadFollowersChart(client);
  loadLikeCommentChart(client);
   loadReachImpresiChart(client);
   loadFrekuensiChart(client);
});
</script>

    </body>
    </html>