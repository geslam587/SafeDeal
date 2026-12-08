<?php
// check_env.php - Safe Deal environment readiness checks (CLI)
// Usage: php check_env.php

declare(strict_types=1);

function out(string $line): void {
    echo $line . PHP_EOL;
}

function fail(string $msg): void {
    out('[FAIL] ' . $msg);
    exit(1);
}

function pass(string $msg): void {
    out('[PASS] ' . $msg);
}

$baseDir = __DIR__;

// -------------------------------
// P0/P1 checks
// -------------------------------

// 1) PHP version >= 8.0 (PHP_VERSION_ID)
$requiredPhpVersionId = 80000;
if ((int)PHP_VERSION_ID < $requiredPhpVersionId) {
    fail("PHP >= 8.0 required. Current: " . PHP_VERSION . " (PHP_VERSION_ID=" . PHP_VERSION_ID . ")");
}
pass('PHP version OK (>= 8.0)');

// 2) Required extensions loaded
$requiredExts = ['mysqli', 'gd', 'fileinfo'];
$missing = [];
foreach ($requiredExts as $ext) {
    if (!extension_loaded($ext)) {
        $missing[] = $ext;
    }
}
if (!empty($missing)) {
    fail('Missing required PHP extensions: ' . implode(', ', $missing));
}
pass('Required extensions loaded: ' . implode(', ', $requiredExts));

// 3) includes/config.php DISPLAY_ERRORS must be strictly false
$configPath = $baseDir . '/includes/config.php';
if (!is_file($configPath)) {
    fail('Cannot find includes/config.php at: ' . $configPath);
}

// config.php should only define constants.
require_once $configPath;

if (!defined('DISPLAY_ERRORS')) {
    fail('DISPLAY_ERRORS constant not defined in includes/config.php');
}

if (DISPLAY_ERRORS !== false) {
    // DISPLAY_ERRORS must be strictly false.
    fail('DISPLAY_ERRORS must be explicitly false. Current: ' . var_export(DISPLAY_ERRORS, true));
}
pass('DISPLAY_ERRORS is explicitly false');


// 4) Directory permissions: verify exist + writable by temp scratch file (write/read/delete)

function dirWriteCheck(string $dir, string $label): void {
    if (!is_dir($dir)) {
        fail("{$label} directory missing: {$dir}");
    }

    $testFile = $dir . DIRECTORY_SEPARATOR . '.safeDeal_write_test_' . getmypid() . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.tmp';
    $payload = 'write_test_' . bin2hex(random_bytes(16));

    $bytes = @file_put_contents($testFile, $payload);
    if ($bytes === false) {
        fail("Cannot write to {$label}: {$dir}");
    }

    $readBack = @file_get_contents($testFile);
    if ($readBack === false || $readBack !== $payload) {
        @unlink($testFile);
        fail("Cannot reliably read back {$label} test file");
    }

    if (!@unlink($testFile)) {
        fail("Cannot delete {$label} test file after writing");
    }

    pass("Write test OK: {$label}");
}

$checkDirs = [
    'logs' => $baseDir . '/logs',
    'uploads/products' => $baseDir . '/uploads/products',
    'uploads/documents' => $baseDir . '/uploads/documents',
    'uploads/profiles' => $baseDir . '/uploads/profiles',
    'uploads/chats_upload_tmp' => $baseDir . '/uploads/chats_upload_tmp',
];

foreach ($checkDirs as $label => $dir) {
    dirWriteCheck($dir, $label);
}

pass('Environment validation succeeded.');
exit(0);



