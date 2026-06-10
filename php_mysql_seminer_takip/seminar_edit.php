<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT * FROM seminars WHERE id = ? AND user_id = ?');
$statement->execute([$id, $_SESSION['user_id']]);
$seminar = $statement->fetch();

if (!$seminar) {
    set_flash('danger', 'Düzenlenecek seminer kaydı bulunamadı.');
    redirect('dashboard.php');
}

$errors = [];
$form = [
    'title' => $seminar['title'],
    'speaker' => $seminar['speaker'],
    'department' => $seminar['department'],
    'seminar_date' => $seminar['seminar_date'],
    'seminar_time' => $seminar['seminar_time'] ? substr($seminar['seminar_time'], 0, 5) : '',
    'modality' => $seminar['modality'],
    'status' => $seminar['status'],
    'notes' => $seminar['notes'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Güvenlik doğrulaması başarısız oldu. Sayfayı yenileyip tekrar deneyin.';
    }

    foreach ($form as $key => $value) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    if ($form['title'] === '') {
        $errors[] = 'Seminer başlığı zorunludur.';
    }

    if ($form['speaker'] === '') {
        $errors[] = 'Konuşmacı alanı zorunludur.';
    }

    if ($form['department'] === '') {
        $errors[] = 'Birim/kurum alanı zorunludur.';
    }

    if ($form['seminar_date'] === '') {
        $errors[] = 'Seminer tarihi zorunludur.';
    }

    if (!$errors) {
        $update = $pdo->prepare('UPDATE seminars SET title = ?, speaker = ?, department = ?, seminar_date = ?, seminar_time = ?, modality = ?, status = ?, notes = ? WHERE id = ? AND user_id = ?');
        $update->execute([
            $form['title'],
            $form['speaker'],
            $form['department'],
            $form['seminar_date'],
            $form['seminar_time'] !== '' ? $form['seminar_time'] : null,
            $form['modality'],
            $form['status'],
            $form['notes'],
            $id,
            $_SESSION['user_id'],
        ]);

        set_flash('success', 'Seminer kaydı güncellendi.');
        redirect('dashboard.php');
    }
}

$pageTitle = 'Seminer Düzenle';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0">Seminer Düzenle</h1>
                    <a class="btn btn-outline-secondary btn-sm" href="dashboard.php">Listeye Dön</a>
                </div>

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="col-md-12">
                        <label class="form-label" for="title">Seminer Başlığı</label>
                        <input class="form-control" type="text" id="title" name="title" value="<?= e($form['title']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="speaker">Konuşmacı</label>
                        <input class="form-control" type="text" id="speaker" name="speaker" value="<?= e($form['speaker']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="department">Birim / Kurum</label>
                        <input class="form-control" type="text" id="department" name="department" value="<?= e($form['department']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="seminar_date">Tarih</label>
                        <input class="form-control" type="date" id="seminar_date" name="seminar_date" value="<?= e($form['seminar_date']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="seminar_time">Saat</label>
                        <input class="form-control" type="time" id="seminar_time" name="seminar_time" value="<?= e($form['seminar_time']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="status">Durum</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Planlandı" <?= selected($form['status'], 'Planlandı') ?>>Planlandı</option>
                            <option value="Hazırlanıyor" <?= selected($form['status'], 'Hazırlanıyor') ?>>Hazırlanıyor</option>
                            <option value="Tamamlandı" <?= selected($form['status'], 'Tamamlandı') ?>>Tamamlandı</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label" for="modality">Seminer Alanı</label>
                        <select class="form-select" id="modality" name="modality">
                            <option value="PET/BT" <?= selected($form['modality'], 'PET/BT') ?>>PET/BT</option>
                            <option value="SPECT" <?= selected($form['modality'], 'SPECT') ?>>SPECT</option>
                            <option value="Miyokard Perfüzyon" <?= selected($form['modality'], 'Miyokard Perfüzyon') ?>>Miyokard Perfüzyon</option>
                            <option value="Radyoaktif Tedavi" <?= selected($form['modality'], 'Radyoaktif Tedavi') ?>>Radyoaktif Tedavi</option>
                            <option value="Genel Nükleer Tıp" <?= selected($form['modality'], 'Genel Nükleer Tıp') ?>>Genel Nükleer Tıp</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label" for="notes">Notlar</label>
                        <textarea class="form-control" id="notes" name="notes"><?= e($form['notes']) ?></textarea>
                    </div>
                    <div class="col-md-12 d-grid">
                        <button class="btn btn-primary" type="submit">Güncelle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
