<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$search = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$params = [$_SESSION['user_id']];
$where = 'WHERE user_id = ?';

if ($search !== '') {
    $where .= ' AND (title LIKE ? OR speaker LIKE ? OR department LIKE ? OR modality LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like);
}

if ($statusFilter !== '') {
    $where .= ' AND status = ?';
    $params[] = $statusFilter;
}

$statement = $pdo->prepare("SELECT * FROM seminars $where ORDER BY seminar_date DESC, seminar_time DESC, id DESC");
$statement->execute($params);
$seminars = $statement->fetchAll();

$countStatement = $pdo->prepare('SELECT COUNT(*) AS total FROM seminars WHERE user_id = ?');
$countStatement->execute([$_SESSION['user_id']]);
$totalSeminars = (int)$countStatement->fetch()['total'];

$pageTitle = 'Seminer Kayıtlarım';
require_once __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Seminer Kayıtlarım</h1>
        <p class="text-muted mb-0">Toplam <?= e((string)$totalSeminars) ?> seminer kaydınız bulunuyor.</p>
    </div>
    <a class="btn btn-primary" href="seminar_create.php">Yeni Seminer Ekle</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="search">Arama</label>
                <input class="form-control" type="text" id="search" name="search" placeholder="Başlık, konuşmacı veya birim ara" value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="status">Durum</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tümü</option>
                    <option value="Planlandı" <?= selected($statusFilter, 'Planlandı') ?>>Planlandı</option>
                    <option value="Hazırlanıyor" <?= selected($statusFilter, 'Hazırlanıyor') ?>>Hazırlanıyor</option>
                    <option value="Tamamlandı" <?= selected($statusFilter, 'Tamamlandı') ?>>Tamamlandı</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-outline-primary" type="submit">Filtrele</button>
            </div>
        </form>
    </div>
</div>

<?php if (!$seminars): ?>
    <div class="alert alert-info">
        Henüz seminer kaydı bulunamadı. İlk kaydınızı oluşturmak için “Yeni Seminer Ekle” butonunu kullanabilirsiniz.
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Başlık</th>
                        <th scope="col">Konuşmacı</th>
                        <th scope="col">Tarih</th>
                        <th scope="col">Alan</th>
                        <th scope="col">Durum</th>
                        <th scope="col" class="text-end">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seminars as $seminar): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($seminar['title']) ?></div>
                                <div class="text-muted small"><?= e(strlen($seminar['notes'] ?? '') > 70 ? substr($seminar['notes'], 0, 70) . '...' : ($seminar['notes'] ?? '')) ?></div>
                            </td>
                            <td><?= e($seminar['speaker']) ?></td>
                            <td>
                                <?= e(date('d.m.Y', strtotime($seminar['seminar_date']))) ?>
                                <?php if ($seminar['seminar_time']): ?>
                                    <span class="text-muted small d-block"><?= e(substr($seminar['seminar_time'], 0, 5)) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($seminar['modality']) ?></td>
                            <td><span class="badge text-bg-secondary"><?= e($seminar['status']) ?></span></td>
                            <td class="text-end">
                                <div class="btn-group" role="group" aria-label="Seminer işlemleri">
                                    <a class="btn btn-sm btn-outline-primary" href="seminar_edit.php?id=<?= e((string)$seminar['id']) ?>">Düzenle</a>
                                    <form method="post" action="seminar_delete.php" onsubmit="return confirm('Bu seminer kaydını silmek istediğinize emin misiniz?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= e((string)$seminar['id']) ?>">
                                        <button class="btn btn-sm btn-outline-danger rounded-start-0" type="submit">Sil</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
