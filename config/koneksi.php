<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db   = getenv('DB_NAME') ?: 'project_pwd';
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) { error_log('Database connection failed: '.mysqli_connect_error()); http_response_code(500); exit('Database connection failed.'); }
mysqli_set_charset($conn, 'utf8mb4');
