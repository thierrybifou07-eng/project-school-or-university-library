<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// config/bootstrap.php

define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', '/project-school-or-university-library');
/**
 * Helpers pour messages flash
 */
function set_flash(string $message, string $type = 'success')
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];

    if ($type === 'success') {
        $_SESSION['flash_success'] = $message;
    } else {
        $_SESSION['flash_error'] = $message;
    }
}

function redirect_with_flash(string $url, string $message = '', string $type = 'success')
{
    if ($message !== '') {
        set_flash($message, $type);
    }
    header('Location: ' . $url);
    exit;
}
?>