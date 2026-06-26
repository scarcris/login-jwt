<?php
// agregar_usuario_test.php - Ejecutar UNA VEZ para agregar usuario de prueba

try {
    $db = new PDO('sqlite:usuarios.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Datos del nuevo usuario de prueba
    $nuevo_usuario = 'JUliana';
    $nueva_password = 'enfermera12'; // Contraseña en texto plano
    $nuevo_rol = 'enfermera'; // Puede ser: admin, editor, viewer, etc.
    
    // Hashear la contraseña (NUNCA guardar en texto plano)
    $password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
    
    // Insertar nuevo usuario
    $stmt = $db->prepare("INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)");
    $stmt->execute([$nuevo_usuario, $password_hash, $nuevo_rol]);
    
    echo "✅ Usuario agregado exitosamente:<br>";
    echo "<strong>Usuario:</strong> $nuevo_usuario<br>";
    echo "<strong>Contraseña:</strong> $nueva_password<br>";
    echo "<strong>Rol:</strong> $nuevo_rol<br>";
    echo "<br><a href='index.html'>Ir al Login</a>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>