<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Güvenlik doğrulaması başarısız oldu. Sayfayı yenileyip tekrar deneyin.';
    }

    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordRepeat = $_POST['password_repeat'] ?? '';

    if ($fullName === '') {
        $errors[] = 'Ad soyad alanı boş bırakılamaz.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Geçerli bir e-posta adresi girin.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Şifre en az 6 karakter olmalıdır.';
    }

    if ($password !== $passwordRepeat) {
        $errors[] = 'Şifre tekrarı eşleşmiyor.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $errors[] = 'Bu e-posta adresi ile daha önce kayıt olunmuş.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $statement = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
            $statement->execute([$fullName, $email, $passwordHash]);

            set_flash('success', 'Kayıt başarılı. Şimdi giriş yapabilirsiniz.');
            redirect('login.php');
        }
    }
}

$pageTitle = 'Kayıt Ol';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Kayıt Ol</h1>
                <p class="text-muted">Seminer kayıtlarınızı yönetmek için yeni hesap oluşturun.</p>

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="full_name">Ad Soyad</label>
                        <input class="form-control" type="text" id="full_name" name="full_name" value="<?= e($fullName) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">E-posta</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Şifre</label>
                        <input class="form-control" type="password" id="password" name="password" required>
                        <div class="form-text">Şifre veritabanına hash'lenmiş olarak kaydedilir.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password_repeat">Şifre Tekrarı</label>
                        <input class="form-control" type="password" id="password_repeat" name="password_repeat" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Kayıt Ol</button>
                </form>
                <div class="text-center mt-3">
                    <a class="link-primary" href="login.php">Zaten hesabınız var mı? Giriş yapın.</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
