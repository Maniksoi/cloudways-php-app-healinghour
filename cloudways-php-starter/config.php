<?php
// Basic config. For secrets from Cloudways, copy them from the panel (MySQL Access).
// You can also override via environment variables (preferred).

define('APP_NAME', getenv('APP_NAME') ?: 'Cloudways PHP Starter');

// Database (optional). Leave blank if not needed.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
