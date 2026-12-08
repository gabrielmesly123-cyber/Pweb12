<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/helpers.php';
if (!empty($_SESSION['user'])) {
    header('Location: /Pweb12/dashboard.php');
} else {
    header('Location: /Pweb12/auth/login.php');
}
exit;
