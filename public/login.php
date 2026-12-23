<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
if ($viewer = current_user()) { redirect($viewer->isAdmin() ? 'admin.php' : 'index.php'); }
$pageTitle = 'Masuk';
$dashboardType = 'auth';
$error = null;
$selectedRole = 'customer';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $selectedRole = is_string($_POST['role'] ?? null) ? $_POST['role'] : '';
    try {
        $user = $authService->login(
            is_string($_POST['email'] ?? null) ? $_POST['email'] : '',
            is_string($_POST['password'] ?? null) ? $_POST['password'] : '',
            $selectedRole
        );
        session_regenerate_id(true);
        $_SESSION['user'] = $user->toArray();
        flash('success', 'Senang melihatmu kembali, ' . $user->getName() . '!');
        redirect($user->isAdmin() ? 'admin.php' : 'index.php');
    } catch (\EbookLibrary\Exceptions\AppException $exception) {
        $error = $exception->getMessage();
    }
}
require dirname(__DIR__) . '/src/Views/header.php';
?>
<section class="auth-layout"><div class="auth-aside"><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Ceritamu<br><em>menunggu.</em></h1><p>Masuk lagi dan lanjutkan perjalanan membaca yang sempat tertunda.</p><div class="quote-card">“Sebuah buku adalah mimpi yang dapat kamu pegang.”</div></div>
<div class="auth-card"><span class="eyebrow">MASUK KE AKUN</span><h2>Halo lagi.</h2><p>Belum punya akun? <a href="register.php">Daftar gratis</a></p>
<?php if ($error): ?><div class="notice notice-error" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack" data-validate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Masuk sebagai<select name="role" required><option value="customer" <?= $selectedRole === 'customer' ? 'selected' : '' ?>>Customer / Member</option><option value="admin" <?= $selectedRole === 'admin' ? 'selected' : '' ?>>Admin</option></select></label>
<label>Email<input type="email" name="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="nama@email.com"></label>
<label>Kata sandi<input type="password" name="password" autocomplete="current-password" required placeholder="Masukkan kata sandi"></label>
<button class="button button-full" type="submit">Masuk <span>↗</span></button>
</form><div class="demo-hint"><strong>Akun admin demo</strong><br>admin@ruangbaca.test · admin12345<br><span>Pilih Admin pada “Masuk sebagai”.</span></div></div></section>
<?php require dirname(__DIR__) . '/src/Views/footer.php'; ?>
