<?php
include "config.php";

session_start();



// ...lanjut logika ajax


$action=$_POST['action']??'';
$client=$_POST['client']??'';



// mapping
$clients = [
  "client1" => "pdc",
  "client2" => "reunion",
  "client3" => "Gafi",
  "client4" => "Texal",
    "client5" => "Nabur",
    "client6" => "Coway_lighter",
    "client7" => "Eikyo",
    "client8" => "LGTR",
    "client9" => "Raddine",
    "client10" => "Lite_CC"   
];

if (isset($_POST['action']) && $_POST['action'] == "getClients") {
    echo json_encode($clients);
    exit;
}

if($action=="loadData"){
$section = $_POST['section'];
$bulan = $_POST['bulan'] ?? '';
$tahun = $_POST['tahun'] ?? '';
$start_day = $_POST['start_day'] ?? '';
$end_day = $_POST['end_day'] ?? '';

$where = "WHERE 1=1";

if($bulan != '') {
    $where .= " AND MONTH(tanggal_posting) = '$bulan'";
}
if($tahun != '') {
    $where .= " AND YEAR(tanggal_posting) = '$tahun'";
}
if($start_day != '' && $end_day != '') {
    $where .= " AND DAY(tanggal_posting) BETWEEN '$start_day' AND '$end_day'";
} elseif($start_day != '') {
    $where .= " AND DAY(tanggal_posting) >= '$start_day'";
} elseif($end_day != '') {
    $where .= " AND DAY(tanggal_posting) <= '$end_day'";
}

$sql = "SELECT * FROM $client $where ORDER BY tanggal_posting ASC";

  $q=mysqli_query($conn,$sql);
   $no = 1;
   echo "<div class='ikan'>";
  echo "<table class='table table-bordered'>";
  echo "<tr class='table-dark'>";
  if($section=="content"){
   
    echo "<th>No</th><th>Judul</th><th>Type</th><th>Inspiration</th><th>Strategy</th><th>Pillar</th><th>Hook</th><th>Needs</th><th>Durasi</th><th>Komposisi</th><th>Note</th><th>Tanggal Posting (Y-M-D)</th><th>Tanggal Deadline (Y-M-D)</th><th>Link</th><th>Status</th><th>Aksi</th>";
  } else {
    echo "<th>No</th><th>Judul</th><th>Link</th><th>Tanggal Posting (Y-M-D)</th><th>Reach</th><th>Impresi</th><th>Frekuensi</th><th>Likes</th><th>Comment</th><th>Share</th><th>Saves</th><th>Total Engagement</th><th>New Follower</th><th>Aksi</th>";
  }
  echo "</tr>";
  
  while($row=mysqli_fetch_assoc($q)){
     $insp = $row['inspiration'] ? "<a href='".htmlspecialchars($row['inspiration'])."' target='_blank'>Inspiration</a>" : "-";
    $link = $row['link_content'] ? "<a href='".htmlspecialchars($row['link_content'])."' target='_blank'>Link Content</a>" : "-";
    $tglp = $row['tanggal_posting'] ? htmlspecialchars($row['tanggal_posting']) : "-";
    $tgld = $row['tanggal_deadline'] ? date("Y-m-d H:i", strtotime($row['tanggal_deadline'])) : "-";
    echo "<tr>";
    if($section=="content"){
      echo "<td>".$no++."</td>";
      echo "  <td>{$row['judul']}</td>
            <td>{$row['type']}</td>";
      echo"<td>".$insp."</td>";
     echo"<td>{$row['strategy']}</td>
            <td>{$row['pillar']}</td>
            <td>{$row['hook']}</td>
            <td>{$row['needs']}</td>
            <td>{$row['durasi']}</td>
            <td>{$row['komposisi']}</td>
            <td>{$row['note']}</td>
            <td>".$tglp."</td>
            <td>".$tgld."</td>
            <td>".$link."</td>
            <td>{$row['status']}</td>
            <td>
              <button class='btn btn-warning btn-sm btnEdit' data-id='{$row['id']}'>Edit</button>
              <button class='btn btn-danger btn-sm btnHapus' data-id='{$row['id']}'>Hapus</button>
              <button class='btn btn-info btn-sm btnAnalisis' data-id='{$row['id']}'>Analisis</button>
            </td>";
    } else {
      echo "<td>".$no++."</td>
       <td>{$row['judul']}</td>
            <td>".$link."</td>
            <td>".$tglp."</td>
            <td>{$row['reach']}</td>
            <td>{$row['impresi']}</td>
            <td>{$row['frekuensi']}</td>
            <td>{$row['likes']}</td>
            <td>{$row['comment']}</td>
            <td>{$row['share']}</td>
            <td>{$row['saves']}</td>
            <td>{$row['total_engagement']}</td>
            <td>{$row['new_follower']}</td>
            <td>
             <button class='btn btn-info btn-sm btnCheck' data-id='".$row['id']."'>Check</button>
              <button class='btn btn-warning btn-sm btnEdit' data-id='{$row['id']}'>Edit</button>
              <button class='btn btn-danger btn-sm btnHapus' data-id='{$row['id']}'>Hapus</button>
            </td>";
    }
    echo "</tr>";
  }
  echo "</table>";
  echo "</div>";
  exit;
}

if($action=="add"){
  $cols="judul,inspiration,type,strategy,pillar,hook,needs,durasi,komposisi,note,tanggal_posting,tanggal_deadline,link_content,status";
  $vals="'{$_POST['judul']}','{$_POST['inspiration']}','{$_POST['type']}','{$_POST['strategy']}','{$_POST['pillar']}','{$_POST['hook']}','{$_POST['needs']}','{$_POST['durasi']}','{$_POST['komposisi']}','{$_POST['note']}','{$_POST['tanggal_posting']}','{$_POST['tanggal_deadline']}','{$_POST['link_content']}','{$_POST['status']}'";
  $sql="INSERT INTO $client ($cols) VALUES ($vals)";
  mysqli_query($conn,$sql); exit;
}

if($action=="edit"){
  $id=$_POST['id'];
  $updates=[];
  foreach($_POST as $k=>$v){
    if(in_array($k,['id','client','action'])) continue;
    $updates[]="$k='".mysqli_real_escape_string($conn,$v)."'";
  }
  $sql="UPDATE $client SET ".implode(",",$updates)." WHERE id='$id'";
  mysqli_query($conn,$sql); exit;
}

if($action=="delete"){
  $id=$_POST['id'];
  mysqli_query($conn,"DELETE FROM $client WHERE id='$id'");
  exit;
}

if($action=="addAnalisis"){
  $id=$_POST['id'];
  $updates=[];
  foreach(['reach','impresi','frekuensi','likes','comment','share','saves','total_engagement','new_follower'] as $k){
    $v=$_POST[$k]??0;
    $updates[]="$k='".mysqli_real_escape_string($conn,$v)."'";
  }
  $sql="UPDATE $client SET ".implode(",",$updates)." WHERE id='$id'";
  mysqli_query($conn,$sql); exit;
}

if($action=="getData"){
  $id=$_POST['id'];
  $q=mysqli_query($conn,"SELECT * FROM $client WHERE id='$id'");
  echo json_encode(mysqli_fetch_assoc($q)); exit;
}

// impresi
// Reach & Impresi
if($_POST['action'] == "getReachImpresi"){
    $client = $_POST['client'];
    $bulan = $_POST['bulan'] ?? '';
    $tahun = $_POST['tahun'] ?? '';
    $start_day = $_POST['start_day'] ?? '';
    $end_day = $_POST['end_day'] ?? '';

    $where = "WHERE 1=1";
    if($bulan != '') $where .= " AND MONTH(tanggal_posting)='$bulan'";
    if($tahun != '') $where .= " AND YEAR(tanggal_posting)='$tahun'";
    if($start_day != '' && $end_day != '') $where .= " AND DAY(tanggal_posting) BETWEEN '$start_day' AND '$end_day'";
    elseif($start_day != '') $where .= " AND DAY(tanggal_posting) >= '$start_day'";
    elseif($end_day != '') $where .= " AND DAY(tanggal_posting) <= '$end_day'";

    $sql = "SELECT judul, reach, impresi FROM $client $where ORDER BY tanggal_posting ASC";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()){ $data[] = $row; }
    echo json_encode($data);
    exit;
}


// Likes, Comment, Share, Saves
if($_POST['action'] == "getLike"){
    $client = $_POST['client'];
     $bulan = $_POST['bulan'] ?? '';
    $tahun = $_POST['tahun'] ?? '';
    $start = $_POST['start_date'] ?? '';
    $end   = $_POST['end_date'] ?? '';

    $where = "WHERE 1=1";
    if($bulan != '') $where .= " AND MONTH(tanggal_posting)='$bulan'";
    if($tahun != '') $where .= " AND YEAR(tanggal_posting)='$tahun'";
    if($start_day != '' && $end_day != '') $where .= " AND DAY(tanggal_posting) BETWEEN '$start_day' AND '$end_day'";
    elseif($start_day != '') $where .= " AND DAY(tanggal_posting) >= '$start_day'";
    elseif($end_day != '') $where .= " AND DAY(tanggal_posting) <= '$end_day'";

    $sql = "SELECT likes, comment, share, saves, judul 
            FROM $client 
            $where 
            ORDER BY tanggal_posting ASC";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// Followers
if($_POST['action'] == "getF"){
    $client = $_POST['client'];
     $bulan = $_POST['bulan'] ?? '';
    $tahun = $_POST['tahun'] ?? '';
    $start = $_POST['start_date'] ?? '';
    $end   = $_POST['end_date'] ?? '';

    $where = "WHERE 1=1";
    if($bulan != '') $where .= " AND MONTH(tanggal_posting)='$bulan'";
    if($tahun != '') $where .= " AND YEAR(tanggal_posting)='$tahun'";
    if($start_day != '' && $end_day != '') $where .= " AND DAY(tanggal_posting) BETWEEN '$start_day' AND '$end_day'";
    elseif($start_day != '') $where .= " AND DAY(tanggal_posting) >= '$start_day'";
    elseif($end_day != '') $where .= " AND DAY(tanggal_posting) <= '$end_day'";

    $sql = "SELECT new_follower, judul 
            FROM $client 
             $where 
            ORDER BY tanggal_posting ASC";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// Frekuensi
if($_POST['action'] == "getFrekuensi"){
    $client = $_POST['client'];
     $bulan = $_POST['bulan'] ?? '';
    $tahun = $_POST['tahun'] ?? '';
    $start = $_POST['start_date'] ?? '';
    $end   = $_POST['end_date'] ?? '';

     $where = "WHERE 1=1";
    if($bulan != '') $where .= " AND MONTH(tanggal_posting)='$bulan'";
    if($tahun != '') $where .= " AND YEAR(tanggal_posting)='$tahun'";
    if($start_day != '' && $end_day != '') $where .= " AND DAY(tanggal_posting) BETWEEN '$start_day' AND '$end_day'";
    elseif($start_day != '') $where .= " AND DAY(tanggal_posting) >= '$start_day'";
    elseif($end_day != '') $where .= " AND DAY(tanggal_posting) <= '$end_day'";

    $sql = "SELECT frekuensi, judul 
            FROM $client 
             $where 
            ORDER BY tanggal_posting ASC";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}


//check


?>
