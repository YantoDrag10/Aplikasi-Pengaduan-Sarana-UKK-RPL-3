<?php
// Admin mengelola kategori sarana
require 'config.php';
wajibLogin('admin');
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    if (isset($_POST['hapus'])) {
        $id = (int) $_POST['hapus'];
        if (query('SELECT 1 FROM input_aspirasi WHERE id_kategori = ?', [$id])->fetch()) {
            $pesan = 'Kategori tidak bisa dihapus karena sudah dipakai pengaduan.';
        } else {
            query('DELETE FROM kategori WHERE id_kategori = ?', [$id]);
        }
    } else {
        $nama = trim($_POST['nama'] ?? '');
        if ($nama !== '') query('INSERT INTO kategori (ket_kategori) VALUES (?)', [mb_substr($nama, 0, 30)]);
    }
}

kepala('Kategori sarana', ['admin.php' => 'Pengaduan', 'kategori.php' => 'Kategori', 'logout.php' => 'Keluar']);
?>
<?php if ($pesan): ?><p class="pesan salah"><?= e($pesan) ?></p><?php endif ?>
<form method="post" class="kotak sempit">
    <?= inputToken() ?>
    <label>Nama kategori baru<input name="nama" maxlength="30" required></label>
    <button>Tambah kategori</button>
</form>
<ul class="daftar">
<?php foreach (query('SELECT * FROM kategori ORDER BY ket_kategori') as $k): ?>
    <li><span><?= e($k['ket_kategori']) ?></span>
        <form method="post"><?= inputToken() ?><button name="hapus" value="<?= $k['id_kategori'] ?>" class="hapus">Hapus</button></form></li>
<?php endforeach ?>
</ul>
<?php kaki();
