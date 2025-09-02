<?php
$host = "localhost";
$user = "root"; // username MySQL
$pass = ""; // password MySQL
$db   = "db_konten";
$dbname = "db_konten"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}

// pemetaan role -> daftar client
$ROLE_CLIENTS = [
  'Admin' => ['client1','client2','client3'],
  'CL1'   => ['client1'],
  'CL2'   => ['client2'],
  'CL3'   => ['client3'],
];

function roleCanAccessClient($role, $client){
  global $ROLE_CLIENTS;
  return isset($ROLE_CLIENTS[$role]) && in_array($client, $ROLE_CLIENTS[$role], true);
}
?>
