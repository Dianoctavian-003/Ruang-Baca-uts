<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
if (current_user()) { redirect('index.php'); }
$pageTitle = 'Daftar member';
$dashboardType = 'auth';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $user = $authService->register((string) ($_POST['name'] ?? ''), (string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));
        session_regenerate_id(true);
        $_SESSION['user'] = $user->toArray();
        flash('success', 'Selamat datang di Ruang Baca, ' . $user->getName() . '!');
        redirect('index.php');
    } catch (\EbookLibrary\Exceptions\AppException $exception) {
        $error = $exception->getMessage();
    }
}
require dirname(__DIR__) . '/src/Views/header.php';
?>
<section class="auth-layout"><div class="auth-aside"><span class="eyebrow">RUANG UNTUK CERITA BARU</span><h1>Mulai dari<br><em>satu halaman.</em></h1><p>Buat akun gratis dan nikmati koleksi bacaan pilihan kami.</p><div class="quote-card">“Membaca adalah perjalanan yang bisa dimulai kapan saja.”</div></div>
<div class="auth-card"><span class="eyebrow">MEMBER BARU</span><h2>Buat akunmu</h2><p>Sudah menjadi member? <a href="login.php">Masuk di sini</a></p>
<?php if ($error): ?><div class="notice notice-error" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack" data-validate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Nama lengkap<input type="text" name="name" autocomplete="name" required minlength="2" value="<?= e($_POST['name'] ?? '') ?>" placeholder="Nama yang ingin kami panggil"></label>
<label>Email<input type="email" name="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="nama@email.com"></label>
<label>Kata sandi<input type="password" name="password" autocomplete="new-password" required minlength="8" placeholder="Minimal 8 karakter"><small>Gunakan setidaknya 8 karakter.</small></label>
<button class="button button-full" type="submit">Buat akun <span>↗</span></button><p class="form-legal">Dengan mendaftar, kamu setuju menggunakan Ruang Baca dengan bijak.</p>
</form></div></section>
<?php require dirname(__DIR__) . '/src/Views/footer.php'; ?>
