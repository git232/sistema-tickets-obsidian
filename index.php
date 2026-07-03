<?php
require_once __DIR__ . '/includes/init.php';

if (Auth::isAuthenticated()) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: pages/login.php');
}
exit;
