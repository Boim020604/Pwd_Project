<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
header('Access-Control-Allow-Origin: ' . (getenv('APP_ORIGIN') ?: 'http://localhost'));
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if (!isset($conn) || !$conn) { respond(500, ['error'=>'Database connection failed']); }
mysqli_set_charset($conn, 'utf8mb4');
function respond(int $status, array $data): never {
    http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit;
}
function body(): array {
    $raw=file_get_contents('php://input'); $data=json_decode($raw ?: '{}',true);
    if (!is_array($data)) respond(400,['error'=>'Invalid JSON body']); return $data;
}
function clean_string(mixed $v, int $max=255): string {
    if (!is_string($v)) return ''; return trim(mb_substr(strip_tags($v),0,$max));
}
function jwt_secret(): string {
    $s=getenv('JWT_SECRET') ?: ''; if (strlen($s)<32) respond(500,['error'=>'JWT_SECRET must contain at least 32 characters']); return $s;
}
function b64u(string $v): string { return rtrim(strtr(base64_encode($v), '+/', '-_'), '='); }
function make_token(array $claims): string {
    $head=b64u(json_encode(['typ'=>'JWT','alg'=>'HS256']));
    $payload=b64u(json_encode($claims)); $sig=b64u(hash_hmac('sha256',"$head.$payload",jwt_secret(),true));
    return "$head.$payload.$sig";
}
function current_user(): array {
    $h=$_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer\s+(.+)$/i',$h,$m)) respond(401,['error'=>'Bearer token required']);
    $parts=explode('.',$m[1]); if(count($parts)!==3) respond(401,['error'=>'Invalid token']);
    [$a,$b,$sig]=$parts; $expected=b64u(hash_hmac('sha256',"$a.$b",jwt_secret(),true));
    if(!hash_equals($expected,$sig)) respond(401,['error'=>'Invalid token signature']);
    $claims=json_decode(base64_decode(strtr($b,'-_','+/')),true);
    if(!is_array($claims) || ($claims['exp'] ?? 0)<time()) respond(401,['error'=>'Token expired or invalid']);
    return ['id'=>(int)$claims['sub'],'role'=>$claims['role'] ?? 'user'];
}
function require_method(string $method): void { if($_SERVER['REQUEST_METHOD']!==$method) respond(405,['error'=>'Method not allowed']); }
