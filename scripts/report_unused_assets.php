<?php
// CLI script: php scripts/report_unused_assets.php
// Finds image files in assets/img that are not referenced anywhere in the project files (by filename).
// Prints a list for review; does NOT delete anything.

$root = realpath(__DIR__ . '/..');
$assetsDir = $root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img';
if (!is_dir($assetsDir)) {
    fwrite(STDERR, "assets/img not found\n");
    exit(1);
}

// gather project files to scan
$exts = ['php','html','js','css','scss','twig'];
$files = [];
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $fn = $file->getPathname();
    $ext = pathinfo($fn, PATHINFO_EXTENSION);
    if (in_array(strtolower($ext), $exts)) $files[] = $fn;
}

$images = [];
$dh = new DirectoryIterator($assetsDir);
foreach ($dh as $f) {
    if ($f->isFile()) {
        $images[] = $f->getFilename();
    }
}

$unused = [];
foreach ($images as $img) {
    $found = false;
    foreach ($files as $file) {
        $contents = @file_get_contents($file);
        if ($contents && strpos($contents, $img) !== false) { $found = true; break; }
    }
    if (!$found) $unused[] = $img;
}

echo "Report Unused Asset Images\n";
echo "========================\n";
echo "Found " . count($images) . " images in assets/img\n";
echo "Unused (not referenced) : " . count($unused) . "\n\n";
if (count($unused) > 0) {
    foreach ($unused as $u) echo " - $u\n";
    echo "\nTo delete files: run 'rm' manually after review or modify this script to delete.\n";
} else {
    echo "No unused images found.\n";
}
