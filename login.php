<?php

require 'vendor/autoload.php';


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Firebase\JWT\JWT;

header('Content-Type: application/json');

$app_url = $_ENV['APP_URL'] ?? 'http://localhost';
header('Access-Control-Allow-Origin: ' . $app_url); 
header('Access-Control-Allow-Credentials: true');

// Obtener variables de entorno con valores por defecto
$secret_key = $_ENV['JWT_SECRET_KEY'] ?? 'clave_por_defecto_cambiar_en_produccion';
$expire_time = (int)($_ENV['JWT_EXPIRE_TIME'] ?? 3600);


$method = $_SERVER['REQUEST_METHOD'] ?? '';

if ($method === 'POST') {
    
    
    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput, true);
    
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Datos JSON inválidos']);
        exit;
    }
    
    $usuario = $data['usuario'] ?? '';
    $password = $data['password'] ?? '';

    // Validar que se enviaron usuario y contraseña
    if (empty($usuario) || empty($password)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Usuario y contraseña son requeridos']);
        exit;
    }

    try {
        
        $db = new PDO('sqlite:usuarios.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Buscar usuario
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            
            // Crear payload del JWT
            $payload = [
                'iss' => $_ENV['APP_NAME'] ?? 'mi_app',
                'iat' => time(),
                'exp' => time() + $expire_time, 
                'user_id' => $user['id'],
                'usuario' => $user['usuario'],
                'rol' => $user['rol']
            ];

            // Generar JWT
            $jwt = JWT::encode($payload, $secret_key, 'HS256');

            // Guardar en cookie segura
            setcookie("jwt_token", $jwt, [
                'expires' => time() + $expire_time,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Strict',
                'secure' => false 
            ]);

            echo json_encode(['success' => true, 'message' => 'Login exitoso']);
            
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error de base de datos']);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error del servidor']);
    }
    
} else {
    
    http_response_code(405); 
    echo json_encode([
        'success' => false, 
        'message' => 'Método no permitido. Use POST con JSON.',
        'hint' => 'Accede desde index.html, no directamente a login.php'
    ]);
    exit;
}
?>