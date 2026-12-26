<?php
/*
 * Full Name:           FATIN NURFITRAH BINTI ROSLAN
 * Student Reg. Number: 18DIT25F1103
 * Class:               DIT 4C
 * Track & Group:       Software
 * Course:              DFP40443 - Full Stack Web Development
 * Assessment:          Practical Work 1
 * Academic Session:    Session II : 2026/2027
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Kuala_Lumpur');

define('BASE_PATH', dirname(__DIR__));
define('LOG_FILE', BASE_PATH . '/logs/app.log');
define('SESSION_TIMEOUT', 600); // 10 minutes (600 seconds)
define('MAX_LOGIN_ATTEMPTS', 3);
define('LOCKOUT_SECONDS', 300); // 5 minutes (300 seconds)

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once BASE_PATH . '/src/Booking/FeeCalculator.php';
