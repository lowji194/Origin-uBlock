<?php
declare(strict_types=1);

$countFile = __DIR__ . '/downloads/apk-count.txt';
$apkRelative = './downloads/Origin-uBlock-v1.0.6.apk';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

function readCount(string $path): int {
    if (!file_exists($path)) {
        return 0;
    }
    $raw = @file_get_contents($path);
    return max(0, (int)trim((string)$raw));
}

if (isset($_GET['stats'])) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['downloads' => readCount($countFile)]);
    exit;
}

$dir = dirname($countFile);
if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
}

$fp = @fopen($countFile, 'c+');
if ($fp !== false) {
    if (flock($fp, LOCK_EX)) {
        $raw = stream_get_contents($fp);
        $count = max(0, (int)trim((string)$raw)) + 1;
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, (string)$count);
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

header('Location: ' . $apkRelative, true, 302);
exit;
