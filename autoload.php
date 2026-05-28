# Autoloader PSR-4 simple (si no se usa Composer)
spl_autoload_register(function ($class) {
    $prefixes = [
        'Controllers\\' => __DIR__ . '/Controllers/',
        'Models\\' => __DIR__ . '/Models/',
        'Middleware\\' => __DIR__ . '/Middleware/'
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }

        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
            return true;
        }
    }

    return false;
});
