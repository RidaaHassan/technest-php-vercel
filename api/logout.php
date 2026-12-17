<?php
require_once __DIR__ . '/config.php';
clear_admin_cookie();
header('Location: /login');
exit;
