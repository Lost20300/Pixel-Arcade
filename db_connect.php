<?php
    // The real settings stay in db_config.php, which git ignores.
    if (!file_exists(__DIR__ . "/db_config.php")) {
        die("Copy db_config.example.php to db_config.php and fill it in.");
    }
    $config = require __DIR__ . "/db_config.php";

	$db_host = $config['host'];

	$db_user = $config['user'];
	$db_pwd = $config['password'];
	$db_db = $config['database'];

	$charset = 'utf8mb4';
	$attr = "mysql:host=$db_host;dbname=$db_db;charset=$charset";
	$options = [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => false,
	];
    	try {
    $pdo = new PDO($attr, $db_user, $db_pwd, $options);
} catch (PDOException $e) {
    die("connection error " . $e->getMessage());
}
    ?>