<?php require 'includes/layout.php'; need('penyewa');
$s=$pdo->prepare("SELECT p.*,u.nama_unit,u.alamat,u.harga,u.fasilitas,u.foto FROM users p LEFT JOIN units u ON u.id=p.unit_id WHERE p.id=?"); $s->execute([$_SESSION['u']['id']]); $d=$s->fetch();
top('Rumah saya'); ?>
<header class="head"><div><h1>Hai, <?=e($d['nama'])?> 👋</h1><p class="muted">Ini informasi rumah yang kamu sewa.</p></div></header>
<?php if(!$d['nama_unit']):?><div class="empty">Kamu belum ditempatkan di unit mana pun. Hubungi admin ya.</div><?php else: $f=foto($d['foto']);?>
<div class="hero"><div class="ph big"><?php if($f):?><img src="<?=$f?>" alt="Foto <?=e($d['nama_unit'])?>"><?php else:?><span>🏠</span><?php endif;?></div>
<div class="info"><h2><?=e($d['nama_unit'])?></h2><p class="muted">📍 <?=e($d['alamat'])?></p>
<div class="facts"><div><small>Sewa per bulan</small><b><?=rp($d['harga'])?></b></div><div><small>Mulai menempati</small><b><?=$d['tgl_masuk']?date('d M Y',strtotime($d['tgl_masuk'])):'-'?></b></div></div>
<h3>Fasilitas</h3><p><?=nl2br(e($d['fasilitas']?:'Belum ada keterangan fasilitas.'))?></p></div></div><?php endif;?>
<div class="panel"><b>Data akun</b><p class="muted">Username: <?=e($d['username'])?> · Telepon: <?=e($d['telepon']?:'-')?></p></div>
<?php bottom();
