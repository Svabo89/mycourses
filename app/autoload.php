<?php
spl_autoload_register(function ($className) {
    $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $className);

    $locations = [
        __DIR__ . '/Controllers/' . basename($classPath) . '.php',
        __DIR__ . '/Models/' . basename($classPath) . '.php',
        __DIR__ . '/Services/' . basename($classPath) . '.php',
        __DIR__ . '/Repositories/' . basename($classPath) . '.php',
        __DIR__ . '/Views/' . basename($classPath) . '.php',
        __DIR__ . '/../' . $classPath . '.php',
    ];

    foreach ($locations as $file) {
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }

    error_log("Autoloader: Could not load class $className");
    return false;
});
