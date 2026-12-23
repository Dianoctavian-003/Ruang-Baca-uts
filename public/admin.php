<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
require_admin();

$pageTitle = 'Dashboard admin';
$dashboardType = 'admin';
$error = null;
$storeCover = static function (): ?string {
    $coverFile = $_FILES['cover'] ?? null;
    if (!is_array($coverFile) || ($coverFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($coverFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new \EbookLibrary\Exceptions\AppException('File sampul gagal diunggah. Silakan coba lagi.');
    }
    if (
        !isset($coverFile['tmp_name'], $coverFile['size'])
        || !is_string($coverFile['tmp_name'])
        || !is_int($coverFile['size'])
        || !is_uploaded_file($coverFile['tmp_name'])
    ) {
        throw new \EbookLibrary\Exceptions\AppException('File sampul tidak valid.');
    }
    if ($coverFile['size'] > 5 * 1024 * 1024) {
        throw new \EbookLibrary\Exceptions\AppException('Ukuran sampul maksimal 5 MB.');
    }

    $imageInfo = getimagesize($coverFile['tmp_name']);
    if (
        $imageInfo === false
        || $imageInfo[2] !== IMAGETYPE_JPEG
        || $imageInfo[0] > 6000
        || $imageInfo[1] > 6000
        || ($imageInfo[0] * $imageInfo[1]) > 20000000
    ) {
        throw new \EbookLibrary\Exceptions\AppException('Sampul harus berupa gambar JPG yang valid dengan ukuran gambar maksimal 20 megapiksel.');
    }

    $image = imagecreatefromjpeg($coverFile['tmp_name']);
    if ($image === false) {
        throw new \EbookLibrary\Exceptions\AppException('Gambar JPG tidak dapat dibaca.');
    }

    $uploadDirectory = __DIR__ . '/uploads';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
        imagedestroy($image);
        throw new \EbookLibrary\Exceptions\AppException('Folder penyimpanan sampul tidak dapat dibuat.');
    }
    $filename = bin2hex(random_bytes(16)) . '.jpg';
    $destination = $uploadDirectory . '/' . $filename;
    $imageSaved = imagejpeg($image, $destination, 88);
    imagedestroy($image);
    if (!$imageSaved) {
        if (is_file($destination)) {
            unlink($destination);
        }
        throw new \EbookLibrary\Exceptions\AppException('Sampul gagal disimpan. Pastikan folder public/uploads dapat ditulis.');
    }

    return 'uploads/' . $filename;
};
$deleteStoredCover = static function (string $cover): void {
    if (preg_match('~\Auploads/[a-f0-9]{32}\.jpg\z~', $cover) !== 1) {
        return;
    }
    $path = __DIR__ . '/' . $cover;
    if (is_file($path) && !unlink($path)) {
        throw new \EbookLibrary\Exceptions\AppException('Data katalog berhasil diperbarui, tetapi file sampul lama gagal dihapus.');
    }
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    try {
        if ($action === 'add_ebook' || $action === 'update_ebook') {
            $editingBook = null;
            if ($action === 'update_ebook') {
                $editingBook = $ebooks->find(is_string($_POST['ebook_id'] ?? null) ? $_POST['ebook_id'] : '');
                if ($editingBook === null) {
                    throw new \EbookLibrary\Exceptions\AppException('E-book yang ingin diedit tidak ditemukan.');
                }
            }

            $title = trim(is_string($_POST['title'] ?? null) ? $_POST['title'] : '');
            $author = trim(is_string($_POST['author'] ?? null) ? $_POST['author'] : '');
            $description = trim(is_string($_POST['description'] ?? null) ? $_POST['description'] : '');
            $category = trim(is_string($_POST['category'] ?? null) ? $_POST['category'] : '');
            $type = is_string($_POST['type'] ?? null) ? $_POST['type'] : '';
            if ($title === '' || $author === '' || $description === '' || $category === '') {
                throw new \EbookLibrary\Exceptions\AppException('Judul, penulis, deskripsi, dan kategori wajib diisi.');
            }
            if (!in_array($type, ['regular', 'premium'], true)) {
                throw new \EbookLibrary\Exceptions\AppException('Pilih jenis pinjaman yang valid.');
            }

            $newCover = $storeCover();
            $removeCover = $editingBook !== null
                && $newCover === null
                && ($_POST['remove_cover'] ?? '') === '1';
            $cover = $newCover
                ?? ($removeCover ? '' : ($editingBook?->getCover() ?? ''));
            $class = $type === 'premium'
                ? \EbookLibrary\Models\EbookPremium::class
                : \EbookLibrary\Models\Ebook::class;
            $id = $editingBook?->getId() ?? bin2hex(random_bytes(6));
            $available = $editingBook?->isAvailable() ?? true;
            $book = new $class($id, $title, $author, $description, $category, $cover, $available);
            try {
                $ebooks->save($book);
            } catch (\Throwable $exception) {
                if ($newCover !== null) {
                    $newCoverPath = __DIR__ . '/' . $newCover;
                    if (is_file($newCoverPath)) {
                        unlink($newCoverPath);
                    }
                }
                throw $exception;
            }

            if ($editingBook !== null && $editingBook->getCover() !== $cover) {
                $deleteStoredCover($editingBook->getCover());
            }
            flash('success', $editingBook === null ? 'E-book baru berhasil ditambahkan ke katalog.' : 'Perubahan e-book berhasil disimpan.');
            redirect('admin.php');
        }

        if ($action === 'delete_ebook') {
            $id = is_string($_POST['ebook_id'] ?? null) ? $_POST['ebook_id'] : '';
            $book = $ebooks->find($id);
            if ($book === null) {
                throw new \EbookLibrary\Exceptions\AppException('E-book yang ingin dihapus tidak ditemukan.');
            }
            foreach ($transactions->all() as $transaction) {
                if ($transaction->getEbookId() !== $id) {
                    continue;
                }
                if ($transaction->isActive()) {
                    throw new \EbookLibrary\Exceptions\AppException('E-book masih dipinjam. Pengguna harus mengembalikannya sebelum buku ini bisa dihapus.');
                }
                $transaction->preserveEbookDetails($book->getTitle(), $book->getAuthor());
                $transactions->save($transaction);
            }

            $ebooks->delete($id);
            $deleteStoredCover($book->getCover());
            flash('success', 'E-book berhasil dihapus. Riwayat transaksi tetap tersimpan.');
            redirect('admin.php');
        }
    } catch (\EbookLibrary\Exceptions\AppException $exception) {
        $error = $exception->getMessage();
    }
}

$catalog = $ebooks->all();
$allUsers = $users->all();
$allTransactions = $transactions->all();
$activeCount = count(array_filter($allTransactions, static fn ($item) => $item->isActive()));
$editingBook = isset($_GET['edit']) && is_string($_GET['edit']) ? $ebooks->find($_GET['edit']) : null;
require dirname(__DIR__) . '/src/Views/header.php';
?>
<section class="page-intro admin-intro dashboard-hero">
    <div><span class="eyebrow">PUSAT KENDALI</span><h1>Halo, <em>Admin.</em></h1><p>Kelola koleksi dan lihat aktivitas Ruang Baca.</p></div>
    <a class="button" href="#tambah-buku">Tambah e-book <span>＋</span></a>
</section>
<?php if ($error): ?><div class="notice notice-error" role="alert"><?= e($error) ?></div><?php endif; ?>
<section class="stats-grid">
    <article class="stat-card"><span>Total koleksi</span><strong><?= count($catalog) ?></strong><small>e-book di katalog</small></article>
    <article class="stat-card"><span>Member terdaftar</span><strong><?= count(array_filter($allUsers, static fn ($person) => !$person->isAdmin())) ?></strong><small>pembaca Ruang Baca</small></article>
    <article class="stat-card"><span>Pinjaman aktif</span><strong><?= $activeCount ?></strong><small>sedang dibaca</small></article>
    <article class="stat-card"><span>Total transaksi</span><strong><?= count($allTransactions) ?></strong><small>sejak awal</small></article>
</section>
<section class="admin-columns">
    <div class="panel" id="tambah-buku">
        <span class="eyebrow"><?= $editingBook ? 'PERBARUI KOLEKSI' : 'KATALOG' ?></span>
        <h2><?= $editingBook ? 'Edit e-book' : 'Tambah e-book' ?></h2>
        <form method="post" enctype="multipart/form-data" class="form-stack" data-validate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="<?= $editingBook ? 'update_ebook' : 'add_ebook' ?>">
            <?php if ($editingBook): ?><input type="hidden" name="ebook_id" value="<?= e($editingBook->getId()) ?>"><?php endif; ?>
            <label>Judul<input name="title" required maxlength="120" placeholder="Contoh: Atomic Habits" value="<?= e($editingBook?->getTitle() ?? '') ?>"></label>
            <label>Penulis<input name="author" required maxlength="100" placeholder="Nama penulis" value="<?= e($editingBook?->getAuthor() ?? '') ?>"></label>
            <label>Kategori<input name="category" required maxlength="50" placeholder="Contoh: Produktivitas" value="<?= e($editingBook?->getCategory() ?? '') ?>"></label>
            <label>Deskripsi<textarea name="description" rows="4" required maxlength="500" placeholder="Ceritakan sedikit tentang buku ini"><?= e($editingBook?->getDescription() ?? '') ?></textarea></label>
            <?php if ($editingBook?->getCover()): ?>
                <div class="current-cover">
                    <span class="optional">Sampul saat ini</span>
                    <img src="<?= e($editingBook->getCover()) ?>" alt="Sampul <?= e($editingBook->getTitle()) ?>">
                    <label class="cover-remove"><input type="checkbox" name="remove_cover" value="1"> Hapus sampul saat ini</label>
                </div>
            <?php endif; ?>
            <label>File sampul JPG <span class="optional">(opsional, maksimal 5 MB)</span><input name="cover" type="file" accept=".jpg,.jpeg,image/jpeg" aria-describedby="cover-hint"><small id="cover-hint">Pilih file baru untuk mengganti sampul saat ini.</small></label>
            <label>Jenis pinjaman<select name="type"><option value="regular" <?= $editingBook && !($editingBook instanceof \EbookLibrary\Models\EbookPremium) ? 'selected' : '' ?>>Reguler · 7 hari</option><option value="premium" <?= $editingBook instanceof \EbookLibrary\Models\EbookPremium ? 'selected' : '' ?>>Pilihan · 14 hari</option></select></label>
            <button class="button button-full" type="submit"><?= $editingBook ? 'Simpan perubahan' : 'Simpan ke katalog' ?> <span>↗</span></button>
            <?php if ($editingBook): ?><a class="button button-outline button-full" href="admin.php">Batal edit</a><?php endif; ?>
        </form>
    </div>
    <div class="panel catalog-panel" id="daftar-buku">
        <span class="eyebrow">KOLEKSI AKTIF</span><h2>Daftar e-book</h2>
        <?php if ($catalog === []): ?><p>Belum ada e-book.</p><?php else: ?>
            <div class="admin-book-list">
                <?php foreach ($catalog as $book): ?>
                    <article class="admin-book-item" data-search="<?= e(strtolower($book->getTitle() . ' ' . $book->getAuthor() . ' ' . $book->getCategory())) ?>">
                        <div><strong><?= e($book->getTitle()) ?></strong><span><?= e($book->getAuthor()) ?> · <?= e($book->getCategory()) ?></span></div>
                        <span class="admin-availability"><?= $book->isAvailable() ? 'Tersedia' : 'Dipinjam' ?></span>
                        <div class="admin-book-actions">
                            <a class="borrow-button" href="admin.php?edit=<?= e($book->getId()) ?>#tambah-buku">Edit</a>
                            <form method="post" data-confirm="<?= $book->isAvailable() ? 'Hapus e-book ini? Riwayat transaksi lama akan tetap disimpan.' : 'E-book masih dipinjam dan tidak bisa dihapus.' ?>">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete_ebook">
                                <input type="hidden" name="ebook_id" value="<?= e($book->getId()) ?>">
                                <button class="icon-button" aria-label="Hapus <?= e($book->getTitle()) ?>" type="submit">×</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<section class="panel transaction-panel" id="transaksi">
    <span class="eyebrow">AKTIVITAS TERBARU</span><h2>Transaksi peminjaman</h2>
    <?php if ($allTransactions === []): ?><p>Belum ada transaksi peminjaman.</p><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Member</th><th>E-book</th><th>Tanggal pinjam</th><th>Batas kembali</th><th>Status</th></tr></thead><tbody>
            <?php foreach (array_slice(array_reverse($allTransactions), 0, 8) as $transaction): $person = $users->find($transaction->getUserId()); $book = $ebooks->find($transaction->getEbookId()); ?>
                <tr><td><?= e($person?->getName() ?? 'Member tidak ditemukan') ?></td><td><?= e($book?->getTitle() ?? ($transaction->getEbookTitle() ?: 'E-book dihapus')) ?></td><td><?= e((new DateTimeImmutable($transaction->getBorrowedAt()))->format('d M Y')) ?></td><td><?= e((new DateTimeImmutable($transaction->getDueAt()))->format('d M Y')) ?></td><td><span class="status-pill <?= $transaction->isActive() ? 'status-active' : 'status-done' ?>"><?= $transaction->isActive() ? 'Aktif' : 'Selesai' ?></span></td></tr>
            <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</section>
<?php require dirname(__DIR__) . '/src/Views/footer.php'; ?>
