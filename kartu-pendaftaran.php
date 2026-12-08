<?php
require __DIR__ . '/config.php';
$row = null; $searched = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $searched = true;
    $q = $pdo->prepare('SELECT registration_no,full_name,nisn,origin_school,major,created_at,status FROM applicants WHERE registration_no=? AND nisn=?');
    $q->execute([trim($_POST['registration_no'] ?? ''), trim($_POST['nisn'] ?? '')]);
    $row = $q->fetch();
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Kartu Pendaftaran SPMB</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="form-page"><nav class="nav"><a class="brand" href="index.php"><span class="brand-mark">M</span><span>MA’ARIF NU 2<small>KARANGLEWAS</small></span></a><a class="text-link" href="index.php">← Beranda</a></nav>
<main class="status-wrap"><div class="eyebrow">SPMB DIGITAL • <?=e(APP_YEAR)?></div><h1>Your entry<br><em>pass.</em></h1><p>Masukkan nomor pendaftaran dan NISN untuk membuka kartu pendaftaran.</p>
<form method="post" class="status-form"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Nomor pendaftaran<input name="registration_no" required></label><label>NISN<input name="nisn" required inputmode="numeric"></label><button class="btn">Tampilkan Kartu ↗</button></form>
<?php if($searched && !$row): ?><div class="alert alert-error">Data tidak ditemukan. Periksa kembali nomor pendaftaran dan NISN.</div><?php elseif($row): ?>
<section class="print-card"><div class="print-card-head"><div class="brand"><span class="brand-mark">M</span><span>SMK MA’ARIF NU 2<small>KARANGLEWAS</small></span></div><div class="print-label">KARTU PENDAFTARAN<br>SPMB <?=e(APP_YEAR)?></div></div><div class="print-card-body"><div class="section-kicker">IDENTITAS CALON MURID</div><h2><?=e($row['full_name'])?></h2><div class="reg-number"><?=e($row['registration_no'])?></div><div class="print-details"><div><small>NISN</small><b><?=e($row['nisn'])?></b></div><div><small>Asal sekolah</small><b><?=e($row['origin_school'])?></b></div><div><small>Program keahlian</small><b><?=e($row['major'])?></b></div><div><small>Tanggal daftar</small><b><?=e(date('d-m-Y',strtotime($row['created_at'])))?></b></div><div><small>Status saat ini</small><b><?=e($row['status'])?></b></div></div></div><p class="privacy-note">Simpan kartu ini. Bawa saat verifikasi berkas atau daftar ulang sesuai jadwal panitia.</p></section><button class="btn print-button" onclick="window.print()">Cetak / Simpan PDF ↗</button>
<?php endif; ?></main></body></html>
