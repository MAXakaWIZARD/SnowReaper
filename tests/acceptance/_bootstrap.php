<?php

declare(strict_types=1);

register_shutdown_function(function () {
    // Runs after all tests in the suite finish
    
    $savesDir = escapeshellarg(__DIR__ . '/../saves');
    echo 'Restoring save files...' . PHP_EOL;

    // 1. Show modified/deleted files before restoring
    $output = [];
    $exitCode = 0;
    exec("git -C {$savesDir} status --short -- . 2>&1", $output, $exitCode);
    if ($exitCode !== 0) {
        echo 'Failed to run git status' . PHP_EOL;
        return;
    }
    
    if (empty($output)) {
        echo 'No modified save files to restore.' . PHP_EOL;
        return;
    }

    echo implode(PHP_EOL, $output) . PHP_EOL;

    // 2. Restore the files
    $output = [];
    $exitCode = 0;
    exec("git -C {$savesDir} checkout -- . 2>&1", $output, $exitCode);
    
    if ($exitCode !== 0) {
        echo 'Failed to run checkout' . PHP_EOL;
        return;
    }

    if (!empty($output)) {
        echo implode(PHP_EOL, $output) . PHP_EOL;
    }

    echo 'Save files restored successfully.' . PHP_EOL;
});
