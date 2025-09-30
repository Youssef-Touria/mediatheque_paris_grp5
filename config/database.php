<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'mediatheque');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration générale de l'application
define('BASE_URL', 'http://localhost');
define('ADMIN_URL', 'http://admin.localhost');
define('HOST_NAME', 'localhost');
define('APP_NAME', 'Mediathèque');
define('APP_VERSION', '0.5.0');

// Configuration des chemins
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CONTROLLER_PATH', ROOT_PATH . '/controllers');
define('MODEL_PATH', ROOT_PATH . '/models');
define('VIEW_PATH', ROOT_PATH . '/views');
define('INCLUDE_PATH', ROOT_PATH . '/includes');
define('CORE_PATH', ROOT_PATH . '/core');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('COVER_PATH', ROOT_PATH . '/files/cover/'); 