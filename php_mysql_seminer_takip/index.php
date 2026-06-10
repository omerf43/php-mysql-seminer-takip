<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$pageTitle = 'Nükleer Tıp Seminer Takip Sistemi';
require_once __DIR__ . '/includes/header.php';
?>
<section class="row align-items-center app-hero">
    <div class="col-lg-7">
        <span class="badge text-bg-primary mb-3">PHP · MySQL · Bootstrap</span>
        <h1 class="display-5 fw-bold text-dark">Seminer hazırlıklarını tek ekrandan takip edin.</h1>
        <p class="lead text-muted mt-3">
            Bu uygulama, nükleer tıp alanındaki seminer başlıklarını, konuşmacıları, tarihleri ve hazırlık durumlarını kaydetmek için geliştirilmiş yalın PHP tabanlı bir takip sistemidir.
        </p>
        <div class="d-flex gap-2 mt-4">
            <a class="btn btn-primary btn-lg" href="register.php">Hemen Kayıt Ol</a>
            <a class="btn btn-outline-secondary btn-lg" href="login.php">Giriş Yap</a>
        </div>
    </div>
    <div class="col-lg-5 mt-4 mt-lg-0">
        <div class="card border-0 shadow-sm card-hover">
            <div class="card-body p-4">
                <h2 class="h4 card-title">Proje Özellikleri</h2>
                <ul class="list-group list-group-flush mt-3">
                    <li class="list-group-item px-0">Kullanıcı kaydı ve şifreli giriş</li>
                    <li class="list-group-item px-0">Session tabanlı oturum yönetimi</li>
                    <li class="list-group-item px-0">Seminer ekleme, listeleme, düzenleme ve silme</li>
                    <li class="list-group-item px-0">Bootstrap ile responsive arayüz</li>
                    <li class="list-group-item px-0">PDO prepared statement kullanımı</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
