<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$srcDir = __DIR__ . '/../src';

require_once $srcDir . '/func.php';
