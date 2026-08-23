<?php
// login/cerrar.php - Cerrar sesión
session_start();
session_destroy();
header('Location: login.php');
exit;
?>