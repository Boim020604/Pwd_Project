<?php
require_once __DIR__.'/bootstrap.php';
$action=$_GET['action'] ?? '';
if($action==='register') {
 require_method('POST'); $d=body();
 $name=clean_string($d['name']??'',100); $email=filter_var($d['email']??'',FILTER_VALIDATE_EMAIL);
 $phone=clean_string($d['phone']??'',20); $pass=$d['password']??'';
 if(!$name || !$email || !$phone || !is_string($pass) || strlen($pass)<8) respond(422,['error'=>'Nama, email, telepon wajib diisi; password minimal 8 karakter']);
 $st=mysqli_prepare($conn,'SELECT id FROM users WHERE email=?'); mysqli_stmt_bind_param($st,'s',$email); mysqli_stmt_execute($st);
 if(mysqli_stmt_get_result($st)->num_rows) respond(409,['error'=>'Email sudah terdaftar']);
 $hash=password_hash($pass,PASSWORD_DEFAULT); $role='user';
 $st=mysqli_prepare($conn,'INSERT INTO users(name,email,password,phone,role) VALUES(?,?,?,?,?)');
 mysqli_stmt_bind_param($st,'sssss',$name,$email,$hash,$phone,$role);
 if(!mysqli_stmt_execute($st)) respond(500,['error'=>'Gagal membuat akun']);
 respond(201,['message'=>'Registrasi berhasil']);
}
if($action==='login') {
 require_method('POST'); $d=body(); $email=filter_var($d['email']??'',FILTER_VALIDATE_EMAIL); $pass=$d['password']??'';
 if(!$email || !is_string($pass)) respond(422,['error'=>'Email dan password wajib diisi']);
 $st=mysqli_prepare($conn,'SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1'); mysqli_stmt_bind_param($st,'s',$email); mysqli_stmt_execute($st);
 $u=mysqli_fetch_assoc(mysqli_stmt_get_result($st));
 if(!$u || !password_verify($pass,$u['password'])) respond(401,['error'=>'Email atau password salah']);
 $token=make_token(['sub'=>(int)$u['id'],'role'=>$u['role'],'iat'=>time(),'exp'=>time()+3600]);
 unset($u['password']); respond(200,['token'=>$token,'user'=>$u,'expires_in'=>3600]);
}
respond(404,['error'=>'Auth endpoint not found']);
