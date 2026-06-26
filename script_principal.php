<?php
// script_principal.php - Script principal protegido con JWT
require 'vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Obtener variables de entorno
$secret_key = $_ENV['JWT_SECRET_KEY'];

// VERIFICAR AUTENTICACIÓN CON JWT
// ============================================
if (!isset($_COOKIE['jwt_token'])) {
    header('Location: index.html');
    exit;
}

try {
    
    $decoded = JWT::decode($_COOKIE['jwt_token'], new Key($secret_key, 'HS256'));
    
    $user_id = $decoded->user_id;
    $usuario = $decoded->usuario;
    $rol = $decoded->rol;
    
} catch (Exception $e) {
    // Token inválido o expirado
    setcookie("jwt_token", "", time() - 3600, "/");
    header('Location: index.html');
    exit;
}

// ============================================
// AQUÍ VA TODO TU SCRIPT PRINCIPAL
// ============================================
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f0f2f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .user-info { background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .logout-btn:hover { background: #c82333; }
        .verify-btn { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; display: inline-block; margin: 5px; }
        .verify-btn:hover { background: #218838; }
        .result-box { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #007bff; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
        hr { margin: 30px 0; border: none; border-top: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="container">
    <h1>Panel Principal</h1>
    
    <div class="user-info">
        <strong>Usuario:</strong> <?php echo htmlspecialchars($usuario); ?><br>
        <strong>Rol:</strong> <?php echo htmlspecialchars($rol); ?><br>
        <strong>ID:</strong> <?php echo $user_id; ?>
    </div>

    <h2>Contenido Protegido</h2>
    <p>Este es tu script principal. Aquí va toda la funcionalidad de tu aplicación.</p>
    <p>Solo los usuarios autenticados pueden ver esto.</p>

    <!-- BOTÓN DE VERIFICACIÓN DE SESIÓN -->
    <div style="margin: 30px 0;">
        <h3>Verificación de Sesión</h3>
        <p>Haz clic en el botón para verificar que tu token está activo y obtener datos actualizados:</p>
        <button id="btnVerificar" class="verify-btn">Verificar Sesión y Obtener Datos</button>
        
        <div id="resultadoVerificacion" style="display: none;"></div>
    </div>

    <hr>

    <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
</div>

<script>
// Función para verificar la sesión
async function verificarSesion() {
    const resultadoDiv = document.getElementById('resultadoVerificacion');
    const btnVerificar = document.getElementById('btnVerificar');
    
    resultadoDiv.style.display = 'block';
    resultadoDiv.innerHTML = '<p>Verificando sesión...</p>';
    btnVerificar.disabled = true;
    
    try {
        const response = await fetch('verificar_sesion.php', {
            method: 'GET',
            credentials: 'include' 
        });
        
        const data = await response.json();
        
        if (data.action === 'logout') {
            // Token expirado o inválido -
            resultadoDiv.innerHTML = `
                <div class="result-box error">
                    <strong> ${data.message}</strong><br>
                    Redirigiendo al login...
                </div>
            `;
            
            // Eliminar cookie y redirigir
            setTimeout(() => {
                window.location.href = 'logout.php';
            }, 2000);
            
        } else if (data.success) {
            // Sesión activa - Mostrar datos
            resultadoDiv.innerHTML = `
                <div class="result-box success">
                    <strong> ${data.message}</strong><br><br>
                    <strong>Datos del Usuario (desde BD):</strong><br>
                    • ID: ${data.data.user_id}<br>
                    • Usuario: ${data.data.usuario}<br>
                    • Rol: ${data.data.rol}<br>
                    • Token expira en: ${data.data.token_expira_en}<br>
                    • Token expira a las: ${data.data.token_expira_a_las}
                </div>
            `;
        } else {
            resultadoDiv.innerHTML = `
                <div class="result-box error">
                    <strong>❌ Error: ${data.message}</strong>
                </div>
            `;
        }
        
    } catch (error) {
        resultadoDiv.innerHTML = `
            <div class="result-box error">
                <strong>❌ Error de conexión: ${error.message}</strong><br>
                Es posible que el servidor no esté disponible.
            </div>
        `;
    } finally {
        btnVerificar.disabled = false;
    }
}


document.getElementById('btnVerificar').addEventListener('click', verificarSesion);

// VERIFICACIÓN AUTOMÁTICA AL CARGAR LA PÁGINA
//  Verificar e cada 5 minutos
setInterval(() => {
    console.log(' Verificación automática de sesión...');
    fetch('verificar_sesion.php', {
        method: 'GET',
        credentials: 'include'
    })
    .then(response => response.json())
    .then(data => {
        if (data.action === 'logout') {
            alert('Tu sesión ha expirado. Serás redirigido al login.');
            window.location.href = 'logout.php';
        }
    })
    .catch(error => {
        console.error('Error en verificación automática:', error);
    });
}, 300000); 

</script>

</body>
</html>