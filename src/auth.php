<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

session_start();

// Usuarios permitidos (hardcodeados con roles admin/user)
$usuarios_validos = [
    "test@test.com" => ['password' => password_hash("1234", PASSWORD_DEFAULT), 'role' => 'user'],
    "admin@admin.com" => ['password' => password_hash("admin", PASSWORD_DEFAULT), 'role' => 'admin']
];


// Leer el cuerpo JSON del POST
$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) $body = [];

$email = trim($body['email'] ?? '');
$password = trim($body['password'] ?? '');

// Validar campos
if ($email === '' || $password === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Faltan campos']);
    exit;
}

// Verificar usuario
if (!isset($usuarios_validos[$email])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Usuario no encontrado']);
    exit;
}

// Verificar contraseña (usar la clave 'password' del array)
if (!password_verify($password, $usuarios_validos[$email]['password'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Contraseña incorrecta']);
    exit;
}

// Login correcto → guardar sesión con role
$_SESSION['usuario'] = [
    'email' => $email,
    'role'  => $usuarios_validos[$email]['role']
];

// Responder JSON de éxito
echo json_encode(['ok' => true]);
exit;