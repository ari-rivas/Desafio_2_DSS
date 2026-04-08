<?php
session_start();
session_destroy(); // Requisito #3
header("Location: login.php");
exit();
?>
