<?php

// Cargar variables de entorno
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    
    $db = new PDO('sqlite:usuarios.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $db->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        usuario TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        rol TEXT DEFAULT 'usuario'
    )");
    
    $password_hash = password_hash('1234', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT OR IGNORE INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $password_hash, 'admin']);
    
    echo "Base de datos creada exitosamente.<br>";
    echo "Usuario: <strong>admin</strong><br>";
    echo "Contraseña: <strong>1234</strong><br>";
    echo "<br><a href='index.html'>Ir al Login</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>