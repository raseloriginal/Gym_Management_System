<?php
/**
 * Gym Management System - Entry Point
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load Config
require_once '../app/config/config.php';

// Load Helpers
require_once '../app/helpers/session_helper.php';

// Autoload Core Libraries
spl_autoload_register(function($className) {
    $paths = [
        '../app/core/',
        '../app/controllers/',
        '../app/models/'
    ];

    foreach($paths as $path) {
        $file = $path . $className . '.php';
        if(file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Init Core Library
$init = new App();
