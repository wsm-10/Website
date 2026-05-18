<?php
/*$host = 'localhost';
$db   = 'grocery_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';*/
$host = 'sql301.infinityfree.com';   // From your control panel
$db   = 'if0_40115143_grocery_db';   // Your actual database name
$user = 'if0_40115143';              // Your MySQL username
$pass = 'lA0kDdwGRvHlM';             // Your hosting password
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>