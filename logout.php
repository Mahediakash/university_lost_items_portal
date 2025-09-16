<?php
session_start();

// সব session clear করো
$_SESSION = [];
session_destroy();

// আবার login এ redirect করো
header("Location: login.php");
exit;
