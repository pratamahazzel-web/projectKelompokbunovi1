<?php
require_once __DIR__ . '/includes/auth.php';
clearUserSession();
header('Location: index.php');
exit;
