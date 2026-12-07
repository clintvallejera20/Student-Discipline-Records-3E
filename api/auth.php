<?php
require_once __DIR__.'/db.php';
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST') {
    $data = request_data();
    $email = clean_string($data['email'] ?? '');
    $password = (string)($data['password'] ?? '');
    $stmt = db()->prepare('SELECT id,name,email,password_hash,role,advisory_class FROM users WHERE email=? LIMIT 1');
    $stmt->execute([$email]); $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) json_response(['message'=>'Incorrect email or password.'],401);
    session_regenerate_id(true);
    unset($user['password_hash']);
    $_SESSION['user'] = $user;
    json_response(['user'=>$user]);
}
if ($method === 'GET') {
    $user = require_login();
    json_response(['user'=>$user]);
}
if ($method === 'DELETE') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'] ?? '',$p['secure'] ?? false,$p['httponly'] ?? true);
    }
    session_destroy();
    json_response(['message'=>'Signed out.']);
}
json_response(['message'=>'Method not allowed.'],405);
