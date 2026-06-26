<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Eliminar la cookie JWT
setcookie("jwt_token", "", time() - 3600, "/");

header('Location: index.html');
exit;
?>