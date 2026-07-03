<?php
require_once '../includes/init.php';
Auth::logout();
header('Location: login.php');
exit;
