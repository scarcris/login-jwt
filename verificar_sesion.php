<?php
// verificar_sesion.php - Verifica token y realiza acción protegida
require 'vendor/autoload.php';


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

header('Content-Type: application/json');

$secret_key = $_ENV['JWT_SECRET_KEY'];

// Verificar si existe la cookie
if (!isset($_COOKIE['jwt_token'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false, 
        'message' => 'No hay sesión activa',
        'action' => 'logout'
    ]);
    exit;
}

try {
    
    $decoded = JWT::decode($_COOKIE['jwt_token'], new Key($secret_key, 'HS256'));
    
    
    $tiempo_restante = $decoded->exp - time();
    
    if ($tiempo_restante < 0) {
        // Token expirado
        setcookie("jwt_token", "", time() - 3600, "/");
        http_response_code(401);
        echo json_encode([
            'success' => false, 
            'message' => 'Tu sesión ha expirado',
            'action' => 'logout'
        ]);
        exit;
    }
    
    
    // Conectar a la base de datos
    $db = new PDO('sqlite:usuarios.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener datos actualizados del usuario desde la BD
    $stmt = $db->prepare("SELECT id, usuario, rol FROM usuarios WHERE id = ?");
    $stmt->execute([$decoded->user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        http_response_code(404);
        echo json_encode([
            'success' => false, 
            'message' => 'Usuario no encontrado',
            'action' => 'logout'
        ]);
        exit;
    }
    
    // Devolver datos del usuario y tiempo restante
    echo json_encode([
        'success' => true,
        'message' => 'Sesión activa verificada',
        'action' => 'success',
        'data' => [
            'user_id' => $user['id'],
            'usuario' => $user['usuario'],
            'rol' => $user['rol'],
            'token_expira_en' => $tiempo_restante . ' segundos',
            'token_expira_a_las' => date('H:i:s', $decoded->exp)
        ],
        'tiempo_restante_segundos' => $tiempo_restante
    ]);
    
} catch (Exception $e) {
    
    setcookie("jwt_token", "", time() - 3600, "/");
    http_response_code(401);
    echo json_encode([
        'success' => false, 
        'message' => 'Token inválido: ' . $e->getMessage(),
        'action' => 'logout'
    ]);
    exit;
}
?>