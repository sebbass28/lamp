<?php

// Credenciales leídas de variables de entorno (ver .env.example).
// No escribas contraseñas reales en este archivo.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'database_name_here');
define('DB_USER', getenv('DB_USER') ?: 'username_here');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');

$mysqli = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

?>
