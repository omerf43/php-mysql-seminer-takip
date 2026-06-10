<?php
// Lokal kurulum için varsayılan XAMPP/MariaDB bilgileri.
// Hosting alanına yüklerken bu dört değişkeni kendi sunucu bilgilerinize göre değiştirin.
$host = 'localhost';
$dbname = 'seminer_takip';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    exit('Veritabanı bağlantısı kurulamadı. config/database.php dosyasındaki bilgileri kontrol edin.');
}
