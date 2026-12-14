<?php
// Halaman siswa: kirim pengaduan, lihat status, umpan balik, dan histori
require 'config.php';
wajibLogin('siswa');
$nis = $_SESSION['id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $kategori = (int) ($_POST['kategori'] ?? 0);
    $lokasi = trim($_POST['lokasi'] ?? '');
    $ket = trim($_POST['ket'] ?? '');
    $ada = query('SELECT 1 FROM kategori WHERE id_kategori = ?', [$kategori])->fetch();

    if (!$ada || $lokasi === '' || $ket === '') {
        $pesan = 'Kategori, lokasi, dan keterangan wajib diisi.';
    } else {
        // Dua tabel diisi sekaligus, jadi pakai transaksi
        $db->beginTransaction();
        query('INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) VALUES (?,?,?,?)',
              [$nis, $kategori, mb_substr($lokasi, 0, 50), mb_substr($ket, 0, 255)]);
        query('INSERT INTO aspirasi (id_pelaporan) VALUES (?)', [$db->lastInsertId()]);
        $db->commit();
        header('Location: index.php?terkirim=1'); exit;
    }
}

$kategori = query('SELECT * FROM kategori ORDER BY ket_kategori')->fetchAll();
$histori = query('SELECT i.*, k.ket_kategori, a.status, a.feedback
    FROM input_aspirasi i
    JOIN kategori k ON k.id_kategori = i.id_kategori
    JOIN aspirasi a ON a.id_pelaporan = i.id_pelaporan
    WHERE i.nis = ? ORDER BY i.id_pelaporan DESC', [$nis])->fetchAll();

kepala('Pengaduan saya', ['logout.php' => 'Keluar (' . $nis . ')']);
?>
<?php if (isset($_GET['terkirim'])): ?><p class="pesan">Pengaduan terkirim. Pantau statusnya di bawah.</p><?php endif ?>
<?php if ($pesan): ?><p class="pesan salah"><?= e($pesan) ?></p><?php endif ?>

<form method="post" class="kotak">
    <?= inputToken() ?>
    <label>Kategori sarana
        <select name="kategori" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k): ?><option value="<?= $k['id_kategori'] ?>"><?= e($k['ket_kategori']) ?></option><?php endforeach ?>
        </select>
    </label>
    <label>Lokasi<input name="lokasi" maxlength="50" required placeholder="Contoh: Lab Komputer 2"></label>
    <label>Keterangan kerusakan<textarea name="ket" maxlength="255" rows="3" required></textarea></label>
    <button>Kirim pengaduan</button>
</form>

<h2>Histori</h2>
<?php if (!$histori): ?><p>Belum ada pengaduan. Isi formulir di atas untuk melapor.</p><?php endif ?>
<?php foreach ($histori as $h): ?>
<article class="laporan <?= e(strtolower($h['status'])) ?>">
    <span class="status"><?= e($h['status']) ?></span>
    <h3><?= e($h['ket_kategori']) ?> di <?= e($h['lokasi']) ?></h3>
    <p><?= e($h['ket']) ?></p>
    <p class="kecil">Dikirim <?= date('d-m-Y H:i', strtotime($h['tanggal'])) ?></p>
    <p class="balasan"><b>Umpan balik:</b> <?= e($h['feedback'] ?: 'Belum ada') ?></p>
</article>
<?php endforeach; kaki();
