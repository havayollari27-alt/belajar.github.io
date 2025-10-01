<?php
session_start();
session_destroy();
header("Location: pengajuan.php");
exit;
?>
