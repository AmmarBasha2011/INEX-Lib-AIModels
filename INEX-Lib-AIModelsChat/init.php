<?php

function requireAllPHPFiles($dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

    foreach ($iterator as $file) {
        if ($file->isFile() && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            if ($file->getRealPath() !== __FILE__) {
                require_once $file->getRealPath();
            }
        }
    }
}

requireAllPHPFiles(__DIR__);
