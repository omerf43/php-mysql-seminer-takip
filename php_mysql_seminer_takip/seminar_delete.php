<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Güvenlik doğrulaması başarısız oldu.');
    redirect('dashboard.php');
}

$id = (int)($_POST['id'] ?? 0);
$statement = $pdo->prepare('DELETE FROM seminars WHERE id = ? AND user_id = ?');
$statement->execute([$id, $_SESSION['user_id']]);

if ($statement->rowCount() > 0) {
    set_flash('success', 'Seminer kaydı silindi.');
} else {
    set_flash('warning', 'Silinecek kayıt bulunamadı veya bu kayıt size ait değil.');
}

redirect('dashboard.php');
