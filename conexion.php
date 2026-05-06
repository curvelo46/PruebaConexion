<?php
$host = "trolley.proxy.rlwy.net";
$port = "21882";
$db   = "railway";
$user = "root";
$pass = "lHRfAItVEIrzsukATKGDzywBfnSsPuQt";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    echo "Conectado correctamente 🚀";

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>