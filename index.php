<?php

session_start();

$_SESSION['role'] = 'admin';
$_SESSION['user_id'] = '9921';

setcookie("nama_pengguna", "budi santoso", time()+3600, "/");
setcookie("tema_web", "dark-mode", time()+3600, "/");

echo "<h1>cookie dan session berhasil dibuat</h1>";
?>