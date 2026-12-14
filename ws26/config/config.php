<?php
define('db', getenv('DB_NAME') ?: 'db_agenda');
define('usuario', getenv('DB_USER') ?: 'root');
$envPass = getenv('DB_PASS');
define('clave', $envPass !== false ? $envPass : '');
define('host', getenv('DB_HOST') ?: 'localhost');
?>
