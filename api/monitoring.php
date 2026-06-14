<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;
require_once '../config/database.php';
require_once '../config/helpers.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

function json_response($data, $code=200){ http_response_code($code); echo json_encode($data); exit; }
function input_json(){ return json_decode(file_get_contents('php://input'), true) ?? []; }

if($method === 'GET'){
  if($id){
    $stmt=mysqli_prepare($conn,"SELECT * FROM monitoring WHERE id=?"); mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt); $row=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $row ? json_response($row) : json_response(['message'=>'Data tidak ditemukan'],404);
  } else {
    $res=mysqli_query($conn,"SELECT * FROM monitoring ORDER BY waktu_monitoring DESC"); $data=[]; while($r=mysqli_fetch_assoc($res)) $data[]=$r; json_response($data);
  }
}

if($method === 'POST'){
  $d=input_json(); $user_id=$d['user_id'] ?? 1; $lokasi=$d['lokasi_tempat_sampah'] ?? ''; $waktu=$d['waktu_monitoring'] ?? date('Y-m-d H:i:s'); $volume=(int)($d['volume_sampah'] ?? 0); $deskripsi=$d['deskripsi'] ?? ''; $foto=$d['foto_bukti'] ?? 'api-no-file.png'; $status=status_by_volume($volume);
  $stmt=mysqli_prepare($conn,"INSERT INTO monitoring(user_id,lokasi_tempat_sampah,waktu_monitoring,volume_sampah,status_kondisi,deskripsi,foto_bukti) VALUES(?,?,?,?,?,?,?)"); mysqli_stmt_bind_param($stmt,'ississs',$user_id,$lokasi,$waktu,$volume,$status,$deskripsi,$foto); mysqli_stmt_execute($stmt);
  json_response(['message'=>'Data berhasil ditambahkan','id'=>mysqli_insert_id($conn)],201);
}

if($method === 'PUT' || $method === 'PATCH'){
  if(!$id) json_response(['message'=>'ID wajib diisi'],400);
  $d=input_json(); $lokasi=$d['lokasi_tempat_sampah'] ?? ''; $waktu=$d['waktu_monitoring'] ?? date('Y-m-d H:i:s'); $volume=(int)($d['volume_sampah'] ?? 0); $deskripsi=$d['deskripsi'] ?? ''; $foto=$d['foto_bukti'] ?? 'api-no-file.png'; $status=status_by_volume($volume);
  $stmt=mysqli_prepare($conn,"UPDATE monitoring SET lokasi_tempat_sampah=?, waktu_monitoring=?, volume_sampah=?, status_kondisi=?, deskripsi=?, foto_bukti=? WHERE id=?"); mysqli_stmt_bind_param($stmt,'ssisssi',$lokasi,$waktu,$volume,$status,$deskripsi,$foto,$id); mysqli_stmt_execute($stmt);
  json_response(['message'=>'Data berhasil diupdate']);
}

if($method === 'DELETE'){
  if(!$id) json_response(['message'=>'ID wajib diisi'],400);
  $stmt=mysqli_prepare($conn,"SELECT foto_bukti FROM monitoring WHERE id=?"); mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt); $row=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  if($row && file_exists('../uploads/'.$row['foto_bukti'])) unlink('../uploads/'.$row['foto_bukti']);
  $del=mysqli_prepare($conn,"DELETE FROM monitoring WHERE id=?"); mysqli_stmt_bind_param($del,'i',$id); mysqli_stmt_execute($del);
  json_response(['message'=>'Data berhasil dihapus']);
}
json_response(['message'=>'Method tidak didukung'],405);
?>
