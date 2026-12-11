<?php require 'includes/layout.php'; need('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['hapus'])){ $pdo->prepare("DELETE FROM users WHERE id=? AND role='penyewa'")->execute([(int)$_POST['hapus']]); flash('Penyewa dihapus, unitnya kembali tersedia.'); header('Location: tenants.php');exit; }
  $pid=(int)$_POST['id']; $un=trim($_POST['username']); $unit=$_POST['unit_id']!==''?(int)$_POST['unit_id']:null;
  $c=$pdo->prepare("SELECT COUNT(*) FROM users WHERE username=? AND id<>?"); $c->execute([$un,$pid]);
  $o=null; if($unit){ $o=$pdo->prepare("SELECT COUNT(*) FROM users WHERE unit_id=? AND id<>?"); $o->execute([$unit,$pid]); $o=$o->fetchColumn(); }
  if($c->fetchColumn()) { flash('Username sudah dipakai, pilih yang lain.'); header('Location: tenants.php?'.($pid?"edit=$pid":'add=1'));exit; }
  if($o){ flash('Unit itu sudah ditempati penyewa lain.'); header('Location: tenants.php?'.($pid?"edit=$pid":'add=1'));exit; }
  $tgl=$_POST['tgl_masuk']?:null;
  if($pid){ $pdo->prepare("UPDATE users SET nama=?,username=?,telepon=?,unit_id=?,tgl_masuk=? WHERE id=? AND role='penyewa'")->execute([trim($_POST['nama']),$un,trim($_POST['telepon']),$unit,$tgl,$pid]);
    if($_POST['password']!=='') $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($_POST['password'],PASSWORD_DEFAULT),$pid]);
  } else { if($_POST['password']===''){flash('Password wajib diisi untuk penyewa baru.');header('Location: tenants.php?add=1');exit;}
    $pdo->prepare("INSERT INTO users(nama,username,password,role,telepon,unit_id,tgl_masuk) VALUES(?,?,?,'penyewa',?,?,?)")->execute([trim($_POST['nama']),$un,password_hash($_POST['password'],PASSWORD_DEFAULT),trim($_POST['telepon']),$unit,$tgl]); }
  flash('Data penyewa berhasil disimpan.'); header('Location: tenants.php');exit;
}
$form=isset($_GET['add'])||isset($_GET['edit']); $ed=['id'=>0,'nama'=>'','username'=>'','telepon'=>'','unit_id'=>'','tgl_masuk'=>''];
if(isset($_GET['edit'])){ $s=$pdo->prepare("SELECT * FROM users WHERE id=? AND role='penyewa'"); $s->execute([(int)$_GET['edit']]); $ed=$s->fetch()?:$ed; }
$free=$pdo->prepare("SELECT * FROM units u WHERE NOT EXISTS(SELECT 1 FROM users x WHERE x.unit_id=u.id) OR u.id=? ORDER BY nama_unit"); $free->execute([(int)$ed['unit_id']]); $free=$free->fetchAll();
$list=$pdo->query("SELECT p.*,u.nama_unit FROM users p LEFT JOIN units u ON u.id=p.unit_id WHERE p.role='penyewa' ORDER BY p.id DESC")->fetchAll();
top('Penyewa'); ?>
<header class="head"><div><h1>Penyewa</h1><p class="muted"><?=count($list)?> penyewa terdaftar</p></div><?php if(!$form):?><a class="btn" href="?add=1">+ Tambah penyewa</a><?php endif;?></header>
<?php if($form):?>
<form class="panel form" method="post" autocomplete="off"><h2><?=$ed['id']?'Ubah penyewa':'Tambah penyewa baru'?></h2><input type="hidden" name="id" value="<?=$ed['id']?>">
<div class="cols"><label>Nama lengkap<input name="nama" value="<?=e($ed['nama'])?>" required></label><label>No. telepon<input name="telepon" value="<?=e($ed['telepon'])?>"></label></div>
<div class="cols"><label>Username login<input name="username" value="<?=e($ed['username'])?>" required></label>
<label>Password <?=$ed['id']?'(kosongkan jika tidak diubah)':''?><input type="password" name="password" <?=$ed['id']?'':'required'?>></label></div>
<div class="cols"><label>Unit yang disewa<select name="unit_id"><option value="">— Belum ada unit —</option>
<?php foreach($free as $u):?><option value="<?=$u['id']?>" <?=$u['id']==$ed['unit_id']?'selected':''?>><?=e($u['nama_unit'])?> · <?=rp($u['harga'])?></option><?php endforeach;?></select></label>
<label>Tanggal masuk<input type="date" name="tgl_masuk" value="<?=e($ed['tgl_masuk'])?>"></label></div>
<div class="acts"><button class="btn">Simpan penyewa</button><a class="btn ghost" href="tenants.php">Batal</a></div></form>
<?php endif;?>
<?php if(!$list):?><div class="empty">Belum ada penyewa. Tambahkan penyewa agar mereka bisa login dan melihat rumahnya.</div><?php else:?>
<div class="panel tbl"><table><thead><tr><th>Penyewa</th><th>Telepon</th><th>Unit</th><th>Masuk</th><th></th></tr></thead><tbody>
<?php foreach($list as $p):?><tr><td><b><?=e($p['nama'])?></b><br><small class="muted">@<?=e($p['username'])?></small></td><td><?=e($p['telepon'])?:'-'?></td>
<td><?=$p['nama_unit']?'<span class="badge ok">'.e($p['nama_unit']).'</span>':'<span class="badge">Belum ada</span>'?></td>
<td><?=$p['tgl_masuk']?date('d M Y',strtotime($p['tgl_masuk'])):'-'?></td>
<td class="acts"><a class="btn sm ghost" href="?edit=<?=$p['id']?>">Ubah</a><form method="post" onsubmit="return confirm('Hapus penyewa ini?')"><button class="btn sm danger" name="hapus" value="<?=$p['id']?>">Hapus</button></form></td></tr>
<?php endforeach;?></tbody></table></div><?php endif;?>
<?php bottom();
