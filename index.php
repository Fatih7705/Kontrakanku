<?php session_start();
header('Location: '.(empty($_SESSION['u'])?'login.php':($_SESSION['u']['role']==='admin'?'dashboard.php':'my_unit.php')));
