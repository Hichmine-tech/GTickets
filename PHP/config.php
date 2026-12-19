<?php

$databaseUrl = getenv('DATABASE_URL');

try {

    if ($databaseUrl) {
        // Configuration for EthioDeploy
        $db = parse_url($databaseUrl);

        $host = $db['host'];
        $port = $db['port'] ?? 3306;
        $dbname = ltrim($db['path'], '/');
        $username = rawurldecode($db['user']);
        $password = rawurldecode($db['pass']);

    } else {
        // Local configuration for XAMPP
        $host = '127.0.0.1';
        $port = 3306;
        $dbname = 'gestiontickets';
        $username = 'root';
        $password = '';
    }

    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Erreur de connexion à la base de données.");

}
?>