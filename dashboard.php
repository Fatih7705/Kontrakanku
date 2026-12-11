<?php require 'includes/layout.php'; need('admin');
$tot=(int)$pdo->query("SELECT COUNT(*) FROM units")->fetchColumn();
$isi=(int)$pdo->query("SELECT COUNT(DISTINCT unit_id) FROM users WHERE unit_id IS NOT NULL")->fetchColumn();
$pen=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='penyewa'")->fetchColumn();
$kosong=$pdo->query("SELECT * FROM units u WHERE NOT EXISTS(SELECT 1 FROM users x WHERE x.unit_id=u.id) ORDER BY id DESC LIMIT 6")->fetchAll();
$pct=$tot?round($isi/$tot*100):0;
top('Beranda'); ?>
<header class="head"><div><h1>Halo, <?=e($_SESSION['u']['nama'])?> 👋</h1><p class="muted">Ringkasan kontrakan kamu hari ini.</p></div>
<a class="btn" href="units.php?add=1">+ Tambah unit</a></header>
<section class="stats">
 <div class="stat"><span class="ic">🏘️</span><b><?=$tot?></b><small>Jumlah unit</small></div>
 <div class="stat g"><span class="ic">🔑</span><b><?=$tot-$isi?></b><small>Sisa unit tersedia</small></div>
 <div class="stat o"><span class="ic">🛋️</span><b><?=$isi?></b><small>Unit terisi</small></div>
 <div class="stat"><span class="ic">👥</span><b><?=$pen?></b><small>Penyewa</small></div>
</section>
<div class="panel"><div class="row"><b>Tingkat hunian</b><span><?=$pct?>%</span></div><div class="bar"><i style="width:<?=$pct?>%"></i></div></div>
<h2 class="sec">Unit yang siap disewa</h2>
<?php if(!$kosong):?><div class="empty">Semua unit sedang terisi. Tambah unit baru kalau mau menerima penyewa lagi.</div><?php endif;?>
<div class="grid"><?php foreach($kosong as $k): $f=foto($k['foto']);?>
<a class="card" href="units.php?edit=<?=$k['id']?>"><div class="ph"><?php if($f):?><img src="<?=$f?>" alt=""><?php else:?><span>🏠</span><?php endif;?></div>
<div class="cb"><h3><?=e($k['nama_unit'])?></h3><p class="muted"><?=e($k['alamat'])?></p><div class="row"><b><?=rp($k['harga'])?>/bln</b><span class="badge ok">Tersedia</span></div></div></a>
<?php endforeach;?></div>
<?php bottom();
