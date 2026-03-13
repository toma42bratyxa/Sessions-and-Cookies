<?php
session_start();
session_destroy();
setcookie('birthday', '', time() - 3600); 
header('Location: index.php');
exit;