<?php
putenv('PHPUNIT_TESTING=1');

$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['HTTP_HOST'] = 'localhost';

require_once __DIR__ . '/../src/func.php';
