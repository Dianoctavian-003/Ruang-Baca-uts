<?php
declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

use EbookLibrary\Models\Admin;
use EbookLibrary\Models\Ebook;
use EbookLibrary\Models\EbookPremium;

if ($ebooks->all() === []) {
    $ebooks->save(new Ebook(
        'bk-001',
        'Filosofi Teras',
        'Henry Manampiring',
        'Pengantar praktis filsafat Stoisisme untuk menghadapi kehidupan modern dengan lebih tenang.',
        'Pengembangan Diri',
        'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=700&q=80'
    ));
    $ebooks->save(new Ebook(
        'bk-002',
        'Laut Bercerita',
        'Leila S. Chudori',
        'Kisah tentang kehilangan, persahabatan, keluarga, dan perjuangan mencari keadilan.',
        'Fiksi',
        'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=700&q=80'
    ));
    $ebooks->save(new EbookPremium(
        'bk-003',
        'Atomic Habits',
        'James Clear',
        'Panduan membangun kebiasaan baik dan meninggalkan kebiasaan buruk melalui perubahan kecil.',
        'Produktivitas',
        'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=700&q=80'
    ));
}

if ($users->findByEmail('admin@ruangbaca.test') === null) {
    $users->save(new Admin(
        bin2hex(random_bytes(8)),
        'Admin Ruang Baca',
        'admin@ruangbaca.test',
        password_hash('admin12345', PASSWORD_DEFAULT)
    ));
}

echo "Seed selesai.\nAkun admin: admin@ruangbaca.test / admin12345\n";
