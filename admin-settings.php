<?php
require __DIR__ . '/config.php'; require_admin();
$notice='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $values = [
        'registration_open' => isset($_POST['registration_open']) ? '1' : '0',
        'registration_start' => trim($_POST['registration_start'] ?? ''),
        'registration_end' => trim($_POST['registration_end'] ?? ''),
        'whatsapp' => preg_replace('/[^0-9]/','', $_POST['whatsapp'] ?? ''),
        'instagram' => trim($_POST['instagram'] ?? ''),
        'school_email' => trim($_POST['school_email'] ?? ''),
        'school_phone' => trim($_POST['school_phone'] ?? ''),
        'announcement' => trim($_POST['announcement'] ?? ''),
        'show_results' => isset($_POST['show_results']) ? '1' : '0'
    ];
    foreach ($values as $k=>$v) {
        $q=$pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $q->execute([$k,$v]);
    }
    $notice='Pengaturan berhasil disimpan.';
}
$keys=['registration_open','registration_start','registration_end','whatsapp','instagram','school_email','school_phone','announcement','show_results'];
$s=[]; foreach($keys as $k)$s[$k]=setting($pdo,$k, in_array($k,['registration_open','show_results'])?'0':'');
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pengaturan SPMB</title><link rel="stylesheet" href="assets/style.css"></head><body class="admin-page">
<aside class="sidebar"><a class="brand" href="index.php"><span class="brand-mark">M</span><span>MA’ARIF NU 2<small>SPMB ADMIN</small></span></a><div class="side-label">WORKSPACE</div><a href="admin.php">▦ &nbsp; Dashboard</a><a class="side-active" href="admin-settings.php">⚙ &nbsp; Pengaturan</a><a href="index.php">↗ &nbsp; Lihat Website</a><a href="admin-logout.php">⇥ &nbsp; Keluar</a><div class="side-user"><div class="avatar">A</div><div><b><?=e($_SESSION['admin_user']??'Admin')?></b><small>Administrator</small></div></div></aside>
<main class="admin-main"><div class="admin-top"><div><div class="eyebrow">SYSTEM / CONFIGURATION</div><h1>Pengaturan <em>SPMB.</em></h1><p>Atur informasi publik dan status penerimaan murid baru.</p></div><a class="btn btn-small" href="admin.php">Dashboard ↗</a></div>
<?php if($notice):?><div class="alert"><?=e($notice)?></div><?php endif;?>
<form class="settings-form" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="settings-box"><h2>Periode pendaftaran</h2><label class="toggle-line"><span><b>Buka pendaftaran online</b><small>Jika dimatikan, formulir tidak menerima pendaftaran baru.</small></span><input type="checkbox" name="registration_open" value="1" <?=$s['registration_open']==='1'?'checked':''?>></label>
<div class="fields"><label>Tanggal mulai<input type="date" name="registration_start" value="<?=e($s['registration_start'])?>"></label><label>Tanggal berakhir<input type="date" name="registration_end" value="<?=e($s['registration_end'])?>"></label></div></div>
<div class="settings-box"><h2>Kontak sekolah</h2><div class="fields"><label>WhatsApp admin (format 62...)<input name="whatsapp" value="<?=e($s['whatsapp'])?>" placeholder="628xxxxxxxxxx"></label><label>Nomor telepon<input name="school_phone" value="<?=e($s['school_phone'])?>"></label><label>Instagram<input name="instagram" value="<?=e($s['instagram'])?>"></label><label>Email sekolah<input type="email" name="school_email" value="<?=e($s['school_email'])?>"></label></div></div>
<div class="settings-box"><h2>Pengumuman di beranda</h2><label>Pesan pengumuman<textarea name="announcement" rows="4"><?=e($s['announcement'])?></textarea></label><label class="toggle-line"><span><b>Tampilkan pengumuman hasil seleksi</b><small>Kontrol ini disiapkan untuk pengembangan halaman pengumuman.</small></span><input type="checkbox" name="show_results" value="1" <?=$s['show_results']==='1'?'checked':''?>></label></div>
<button class="btn">Simpan Pengaturan ↗</button></form></main></body></html>
