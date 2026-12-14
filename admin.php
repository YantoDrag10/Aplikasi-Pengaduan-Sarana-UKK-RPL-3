<?php
// Halaman admin: daftar pengaduan, filter, ubah status, dan umpan balik
require 'config.php';
wajibLogin('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['Menunggu', 'Proses', 'Selesai'], true)) {
        query('UPDATE aspirasi SET status = ?, feedback = ? WHERE id_aspirasi = ?',
              [$status, mb_substr(trim($_POST['feedback'] ?? ''), 0, 255), (int) $_POST['id']]);
    }
    header('Location: admin.php?' . ($_SERVER['QUERY_STRING'] ?? '')); exit;
}

// Susun filter: per tanggal, bulan, siswa, kategori, dan status
$kondisi = [];
$param = [];
$filter = [
    'tanggal'  => 'DATE(i.tanggal) = ?',
    'bulan'    => "DATE_FORMAT(i.tanggal, '%Y-%m') = ?",
    'nis'      => 'i.nis = ?',
    'kategori' => 'i.id_kategori = ?',
    'status'   => 'a.status = ?',
];
foreach ($filter as $nama => $syarat) {
    if (is_string($_GET[$nama] ?? null) && $_GET[$nama] !== '') {
        $kondisi[] = $syarat;
        $param[] = $_GET[$nama];
    }
}
$where = $kondisi ? 'WHERE ' . implode(' AND ', $kondisi) : '';

$data = query("SELECT i.*, s.kelas, k.ket_kategori, a.id_aspirasi, a.status, a.feedback
    FROM input_aspirasi i
    JOIN siswa s ON s.nis = i.nis
    JOIN kategori k ON k.id_kategori = i.id_kategori
    JOIN aspirasi a ON a.id_pelaporan = i.id_pelaporan
    $where ORDER BY i.id_pelaporan DESC", $param)->fetchAll();
$kategori = query('SELECT * FROM kategori ORDER BY ket_kategori')->fetchAll();
$f = fn($n) => e(is_string($_GET[$n] ?? null) ? $_GET[$n] : '');

kepala('Daftar pengaduan', ['admin.php' => 'Pengaduan', 'kategori.php' => 'Kategori', 'logout.php' => 'Keluar']);
?>
<form class="kotak filter">
    <label>Tanggal<input type="date" name="tanggal" value="<?= $f('tanggal') ?>"></label>
    <label>Bulan<input type="month" name="bulan" value="<?= $f('bulan') ?>"></label>
    <label>NIS siswa<input name="nis" value="<?= $f('nis') ?>"></label>
    <label>Kategori<select name="kategori"><option value="">Semua</option>
        <?php foreach ($kategori as $k): ?><option value="<?= $k['id_kategori'] ?>" <?= $f('kategori') == $k['id_kategori'] ? 'selected' : '' ?>><?= e($k['ket_kategori']) ?></option><?php endforeach ?>
    </select></label>
    <label>Status<select name="status"><option value="">Semua</option>
        <?php foreach (['Menunggu', 'Proses', 'Selesai'] as $s): ?><option <?= $f('status') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?>
    </select></label>
    <button>Saring</button>
    <a href="admin.php">Hapus filter</a>
</form>

<p><?= count($data) ?> pengaduan</p>
<?php foreach ($data as $d): ?>
<article class="laporan <?= e(strtolower($d['status'])) ?>">
    <span class="status"><?= e($d['status']) ?></span>
    <h3><?= e($d['ket_kategori']) ?> di <?= e($d['lokasi']) ?></h3>
    <p><?= e($d['ket']) ?></p>
    <p class="kecil">NIS <?= e($d['nis']) ?>, kelas <?= e($d['kelas']) ?>, <?= date('d-m-Y H:i', strtotime($d['tanggal'])) ?></p>
    <form method="post" class="tanggapan">
        <?= inputToken() ?>
        <input type="hidden" name="id" value="<?= $d['id_aspirasi'] ?>">
        <label>Status<select name="status">
            <?php foreach (['Menunggu', 'Proses', 'Selesai'] as $s): ?><option <?= $d['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?>
        </select></label>
        <label class="lebar">Umpan balik<input name="feedback" maxlength="255" value="<?= e($d['feedback']) ?>"></label>
        <button>Simpan</button>
    </form>
</article>
<?php endforeach; kaki();
