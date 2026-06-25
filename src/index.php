<?php
$host = 'db'; 
$db   = 'test_db';
$user = 'user_db';
$pass = 'password_db';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

echo "<h1>¡Hola Mundo desde Docker Compose!</h1>";

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     echo "<p style='color: green; font-weight: bold;'>✔ Conexión exitosa a la base de datos MySQL.</p>";
} catch (\PDOException $e) {
     echo "<p style='color: orange; font-weight: bold;'>⚠ Esperando inicialización completa de MySQL...</p>";
}
?>
