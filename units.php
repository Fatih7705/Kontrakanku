<?php require 'includes/layout.php'; need('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['hapus'])){ $d=(int)$_POST['hapus'];
    $c=$pdo->prepare("SELECT COUNT(*) FROM users WHERE unit_id=?"); $c->execute([$d]);
    if($c->fetchColumn()) flash('Unit masih ditempati penyewa, pindahkan penyewa dulu sebelum menghapus.');
    else{ $o=$pdo->prepare("SELECT foto FROM units WHERE id=?"); $o->execute([$d]); $o=$o->fetchColumn();
      if($o&&is_file("uploads/$o")) unlink("uploads/$o"); $pdo->prepare("DELETE FROM units WHERE id=?")->execute([$d]); flash('Unit berhasil dihapus.'); }
    header('Location: units.php');exit; }
  $pid=(int)$_POST['id']; $foto=$_POST['foto_lama']??''; $err='';
  if(!empty($_FILES['foto']['name'])&&$_FILES['foto']['error']===0){
    $ext=strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));
    if(in_array($ext,['jpg','jpeg','png','webp'])&&@getimagesize($_FILES['foto']['tmp_name'])&&$_FILES['foto']['size']<5*1024*1024){
      $n=uniqid('unit_').".$ext"; move_uploaded_file($_FILES['foto']['tmp_name'],"uploads/$n");
      if($foto&&is_file("uploads/$foto")) unlink("uploads/$foto"); $foto=$n;
    } else $err='Foto harus JPG/PNG/WEBP dan maksimal 5 MB.'; }
  if($err){ flash($err); header('Location: units.php?'.($pid?"edit=$pid":'add=1'));exit; }
  $v=[trim($_POST['nama_unit']),trim($_POST['alamat']),(int)$_POST['harga'],trim($_POST['fasilitas']),$foto];
  if($pid) $pdo->prepare("UPDATE units SET nama_unit=?,alamat=?,harga=?,fasilitas=?,foto=? WHERE id=?")->execute([...$v,$pid]);
  else $pdo->prepare("INSERT INTO units(nama_unit,alamat,harga,fasilitas,foto) VALUES(?,?,?,?,?)")->execute($v);
  flash('Unit berhasil disimpan.'); header('Location: units.php');exit;
}
$form=isset($_GET['add'])||isset($_GET['edit']); $ed=['id'=>0,'nama_unit'=>'','alamat'=>'','harga'=>'','fasilitas'=>'','foto'=>''];
if(isset($_GET['edit'])){ $s=$pdo->prepare("SELECT * FROM units WHERE id=?"); $s->execute([(int)$_GET['edit']]); $ed=$s->fetch()?:$ed; }
$list=$pdo->query("SELECT u.*,p.nama AS penyewa FROM units u LEFT JOIN users p ON p.unit_id=u.id ORDER BY u.id DESC")->fetchAll();
$tot=count($list); $isi=count(array_filter($list,fn($x)=>$x['penyewa']));
top('Unit kontrakan'); ?>
<header class="head"><div><h1>Unit kontrakan</h1><p class="muted"><?=$tot?> unit · <?=$tot-$isi?> tersedia · <?=$isi?> terisi</p></div>
<?php if(!$form):?><a class="btn" href="?add=1">+ Tambah unit</a><?php endif;?></header>
<?php if($form):?>
<form class="panel form" method="post" enctype="multipart/form-data"><h2><?=$ed['id']?'Ubah unit':'Tambah unit baru'?></h2>
<input type="hidden" name="id" value="<?=$ed['id']?>"><input type="hidden" name="foto_lama" value="<?=e($ed['foto'])?>">
<div class="cols"><label>Nama unit<input name="nama_unit" value="<?=e($ed['nama_unit'])?>" placeholder="Contoh: Kontrakan A1" required></label>
<label>Harga sewa per bulan (Rp)<input type="number" name="harga" min="0" value="<?=e($ed['harga'])?>" required></label></div>
<label>Alamat<input name="alamat" value="<?=e($ed['alamat'])?>" placeholder="Jl. Melati No. 5, Blok A" required></label>
<label>Fasilitas<textarea name="fasilitas" rows="3" placeholder="2 kamar tidur, 1 kamar mandi, dapur, parkir motor"><?=e($ed['fasilitas'])?></textarea></label>
<label>Foto unit<input type="file" name="foto" accept="image/*"></label>
<?php if($f=foto($ed['foto'])):?><img class="prev" src="<?=$f?>" alt=""><?php endif;?>
<div class="acts"><button class="btn">Simpan unit</button><a class="btn ghost" href="units.php">Batal</a></div></form>
<?php endif;?>
<?php if(!$list):?><div class="empty">Belum ada unit. Tambahkan unit pertama beserta fotonya.</div><?php endif;?>
<div class="grid"><?php foreach($list as $k): $f=foto($k['foto']);?>
<div class="card"><div class="ph"><?php if($f):?><img src="<?=$f?>" alt=""><?php else:?><span>🏠</span><?php endif;?>
<span class="badge <?=$k['penyewa']?'no':'ok'?> pos"><?=$k['penyewa']?'Terisi':'Tersedia'?></span></div>
<div class="cb"><h3><?=e($k['nama_unit'])?></h3><p class="muted"><?=e($k['alamat'])?></p>
<p class="small"><?=e($k['fasilitas'])?></p><div class="row"><b><?=rp($k['harga'])?>/bln</b><small class="muted"><?=$k['penyewa']?'👤 '.e($k['penyewa']):'Kosong'?></small></div>
<div class="acts"><a class="btn sm ghost" href="?edit=<?=$k['id']?>">Ubah</a>
<form method="post" onsubmit="return confirm('Hapus unit ini?')"><button class="btn sm danger" name="hapus" value="<?=$k['id']?>">Hapus</button></form></div></div></div>
<?php endforeach;?></div>
<?php bottom();
