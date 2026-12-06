<?php
// Run from the downloaded kit: php install.php /path/to/new-ci4-app
if ($argc !== 2 || !is_dir($argv[1] . '/app/Config') || !is_file($argv[1] . '/spark')) {
    fwrite(STDERR, "Usage: php install.php path/to/existing-ci4-app\n"); exit(1);
}
$target = realpath($argv[1]);
$root = __DIR__ . '/overlay';
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$copy = [];
foreach ($files as $file) {
    $relative = substr($file->getPathname(), strlen($root) + 1);
    $destination = $target . '/' . $relative;
    if (file_exists($destination)) { fwrite(STDERR, "Refusing to overwrite: $relative\n"); exit(1); }
    $copy[] = [$file->getPathname(), $destination];
}
$routes = $target . '/app/Config/Routes.php';
$contents = file_get_contents($routes);
if ($contents === false || str_contains($contents, 'StarterRoutes.php')) { fwrite(STDERR, "Routes file unavailable or already configured.\n"); exit(1); }
foreach ($copy as [$from, $to]) {
    if (!is_dir(dirname($to))) mkdir(dirname($to), 0755, true);
    if (!copy($from, $to)) { fwrite(STDERR, "Copy failed: $to\n"); exit(1); }
}
if (file_put_contents($routes, "\nrequire __DIR__ . '/StarterRoutes.php';\n", FILE_APPEND | LOCK_EX) === false) exit(1);
echo "Starter overlay installed. Review Shield configuration and run migrations.\n";

