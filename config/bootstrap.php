<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// config/bootstrap.php

define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', '/library_assist');
?>