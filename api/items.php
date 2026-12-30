<?php
require_once __DIR__.'/bootstrap.php';
$user=current_user(); $method=$_SERVER['REQUEST_METHOD'];
if($method==='GET') {
 $q=clean_string($_GET['q']??'',100); $type=$_GET['type']??'';
 $sql="SELECT i.id,i.user_id,i.category_id,i.title,i.description,i.type,i.location,i.incident_date,i.image_url,i.status,i.created_at,c.name category_name,u.name owner_name FROM items i JOIN categories c ON c.id=i.category_id JOIN users u ON u.id=i.user_id WHERE i.status<>'closed'";
 $params=[]; $types='';
 if($q!==''){ $sql.=" AND (i.title LIKE ? OR i.location LIKE ?)"; $like="%$q%"; $params=[$like,$like]; $types='ss'; }
 if(in_array($type,['lost','found'],true)){ $sql.=" AND i.type=?"; $params[]=$type; $types.='s'; }
 $sql.=' ORDER BY i.created_at DESC LIMIT 100';
 $st=mysqli_prepare($conn,$sql); if($types) { $bind=[$types]; foreach($params as $k=>$_) $bind[]=&$params[$k]; call_user_func_array([$st,'bind_param'],$bind); }
 mysqli_stmt_execute($st);
 $rs=mysqli_stmt_get_result($st); $items=[]; while($r=mysqli_fetch_assoc($rs)) $items[]=$r;
 respond(200,['data'=>$items]);
}
if($method==='POST') {
 $d=body(); $title=clean_string($d['title']??'',150); $desc=clean_string($d['description']??'',3000);
 $type=$d['type']??''; $location=clean_string($d['location']??'',150); $wa=clean_string($d['whatsapp_number']??'',20);
 $cat=(int)($d['category_id']??0); $date=$d['incident_date']??'';
 if(!$title||!$desc||!in_array($type,['lost','found'],true)||!$location||!preg_match('/^[0-9+ ]{10,20}$/',$wa)||!$cat||!$date) respond(422,['error'=>'Data laporan tidak lengkap atau tidak valid']);
 $st=mysqli_prepare($conn,'INSERT INTO items(user_id,category_id,title,description,type,location,whatsapp_number,incident_date,status) VALUES(?,?,?,?,?,?,?,?,\'open\')');
 mysqli_stmt_bind_param($st,'iissssss',$user['id'],$cat,$title,$desc,$type,$location,$wa,$date);
 if(!mysqli_stmt_execute($st)) respond(500,['error'=>'Gagal menyimpan laporan']);
 respond(201,['message'=>'Laporan berhasil dibuat','id'=>mysqli_insert_id($conn)]);
}
if($method==='PUT') {
 $id=(int)($_GET['id']??0); $d=body(); if(!$id) respond(400,['error'=>'ID tidak valid']);
 $title=clean_string($d['title']??'',150); $desc=clean_string($d['description']??'',3000); $location=clean_string($d['location']??'',150);
 $st=mysqli_prepare($conn,'UPDATE items SET title=?,description=?,location=? WHERE id=? AND user_id=?');
 mysqli_stmt_bind_param($st,'sssii',$title,$desc,$location,$id,$user['id']); mysqli_stmt_execute($st);
 if(mysqli_stmt_affected_rows($st)<1) respond(404,['error'=>'Laporan tidak ditemukan atau tidak dapat diubah']);
 respond(200,['message'=>'Laporan berhasil diperbarui']);
}
if($method==='DELETE') {
 $id=(int)($_GET['id']??0); if(!$id) respond(400,['error'=>'ID tidak valid']);
 $st=mysqli_prepare($conn,'DELETE FROM items WHERE id=? AND user_id=?'); mysqli_stmt_bind_param($st,'ii',$id,$user['id']); mysqli_stmt_execute($st);
 if(mysqli_stmt_affected_rows($st)<1) respond(404,['error'=>'Laporan tidak ditemukan atau bukan milik Anda']);
 respond(200,['message'=>'Laporan berhasil dihapus']);
}
respond(405,['error'=>'Method not allowed']);
