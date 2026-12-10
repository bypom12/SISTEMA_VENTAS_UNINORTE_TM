<?php
require_once("config/auth.php");
header("Location: " . (esta_logueado() ? "view/HOME/index.php" : "view/Login/index.php"));
exit;
