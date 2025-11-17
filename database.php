<?php
$host = 'localhost';
$dbname = 'sistema_de_login';
$username = 'santi';
$password = 'santiago_2411';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // CONFIGURAR ZONA HORARIA PARA ECUADOR
    $pdo->exec("SET time_zone = '-05:00'"); // Zona horaria de Ecuador (UTC-5)
    date_default_timezone_set('America/Guayaquil'); // Zona horaria de Ecuador
    
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>