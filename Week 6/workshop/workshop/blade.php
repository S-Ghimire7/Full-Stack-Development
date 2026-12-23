<?php
require_once __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$blade = new BladeOne(__DIR__ . '/views', __DIR__ . '/cache', BladeOne::MODE_AUTO);

$blade->share('isLoggedIn', isset($_SESSION['user_id']));
$blade->share('username', $_SESSION['username'] ?? '');
