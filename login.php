<?php require 'includes/layout.php';
if(!empty($_SESSION['u'])){header('Location: index.php');exit;}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $s=$pdo->prepare("SELECT * FROM users WHERE username=?"); $s->execute([trim($_POST['username'])]); $u=$s->fetch();
  if($u&&password_verify($_POST['password'],$u['password'])){ session_regenerate_id(true);
    $_SESSION['u']=['id'=>$u['id'],'nama'=>$u['nama'],'role'=>$u['role']]; header('Location: index.php');exit; }
  $err='Username atau password belum cocok. Coba lagi ya.';
}
$tot=(int)$pdo->query("SELECT COUNT(*) FROM units")->fetchColumn();
$sisa=(int)$pdo->query("SELECT COUNT(*) FROM units u WHERE NOT EXISTS(SELECT 1 FROM users x WHERE x.unit_id=u.id)")->fetchColumn();
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk · Kontrakanku</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head>
<body class="login"><div class="lg-art"><div><div class="brand big"><span>🏠</span> Kontrakanku</div>
<h1>Kelola kontrakan jadi lebih tenang.</h1><p>Data penyewa, foto unit, dan sisa unit dalam satu tempat.</p>
<div class="chips"><span class="chip"><b><?=$tot?></b> unit</span><span class="chip ok"><b><?=$sisa?></b> unit tersedia</span></div></div></div>
<form class="lg-card" method="post"><h2>Selamat datang 👋</h2><p class="muted">Masuk untuk melanjutkan.</p>
<?php if($err):?><div class="alert"><?=e($err)?></div><?php endif;?>
<label>Username<input name="username" required autofocus></label><label>Password<input type="password" name="password" required></label>
<button class="btn full">Masuk</button><small class="muted">Admin awal: <code>admin</code> / <code>admin123</code></small></form></body></html>
