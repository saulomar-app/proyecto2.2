<?php
// Definir constantes para las credenciales de la base de datos
define('DB_HOST', 'sqlXXX.infinityfree.com'); // Cambia XXX por tu valor real
define('DB_USER', 'epiz_XXXXXXXX');          // Cambia por tu usuario real
define('DB_PASS', 'TU_PASSWORD');            // Cambia por tu contraseña real
define('DB_NAME', 'epiz_XXXXXXXX_OMAR5AV');  // Cambia por tu base de datos real

// Verificar que las constantes estén definidas
if (!defined('DB_HOST') || !defined('DB_USER') || !defined('DB_PASS') || !defined('DB_NAME')) {
    http_response_code(500);
    exit;
}
?>