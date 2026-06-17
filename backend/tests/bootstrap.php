<?php
require_once __DIR__ . '/../vendor/autoload.php';

$funcCode = file_get_contents(__DIR__ . '/../src/func.php');
if (preg_match('/function\s+is_allowed_pdf_upload\s*\([^)]*\)\s*\{[^}]*\}/', $funcCode, $matches)) {
    eval($matches[0]);
}
