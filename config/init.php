<?php
declare(strict_types=1);

ini_set(option:'display_errors', value: 1);
ini_set(option:'display_startup_errors', value: 1);
error_reporting(error_level: E_ALL);

date_default_timezone_set('Europe/Paris');
const FORMAT_DB = 'Y-m-d H:i:s';
const FORMAT_DISPLAY = 'd/m/Y';

require_once __DIR__ . '/authentification.php';
require_once __DIR__ . '/../database/pdo.php';
require_once  __DIR__ . '/../includes/utils.php';