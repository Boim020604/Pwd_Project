<?php
require_once __DIR__.'/bootstrap.php'; current_user();
require_method('GET');
$rs=mysqli_query($conn,'SELECT id,name FROM categories ORDER BY name');
if(!$rs) respond(500,['error'=>'Gagal mengambil kategori']);
$data=[]; while($r=mysqli_fetch_assoc($rs)) $data[]=$r;
respond(200,['data'=>$data]);
