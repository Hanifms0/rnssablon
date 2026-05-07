<?php
// php scripts/check_logo.php
$dir = __DIR__ . '/../assets/img';
$files = glob($dir . '/logo*');
if (!$files) {
    echo "No logo files found in assets/img\n";
    exit(0);
}
foreach ($files as $f) {
    $basename = basename($f);
    $size = filesize($f);
    $perms = substr(sprintf('%o', fileperms($f)), -4);
    echo "$basename - $size bytes - perms: $perms\n";
    $info = @getimagesize($f);
    if ($info) {
        echo "  MIME: {$info['mime']}, WxH: {$info[0]}x{$info[1]}\n";
    } else {
        echo "  Not a recognized image (getimagesize failed)\n";
    }
}
