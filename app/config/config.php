<?php
// DB Params
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gms_db');

// App Root
define('APPROOT', dirname(dirname(__FILE__)));

// URL Root (Dynamic Detection)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script = $_SERVER['SCRIPT_NAME'];
$url_root = $protocol . "://" . $host . str_replace('/public/index.php', '', $script);
define('URLROOT', $url_root);

// Site Name
define('SITENAME', 'PowerGym GMS');

// App Version
define('APPVERSION', '1.0.0');
