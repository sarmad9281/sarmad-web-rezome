<?php
/** Run from CLI outside public_html. Dry run unless SARMAD_DEPLOY_APPLY=1. */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }

$root = '/home/sarmadfa/domains/sarmadfallahzadeh.ir';
$public = $root . '/public_html';
$state = $root . '/sarmad-deploy-state';
$url = 'https://github.com/sarmad9281/sarmad-web-rezome/archive/refs/heads/main.zip';
$files = [
    'index.php', 'deploy-status.php',
    'inc/admin_api.php', 'inc/adminviews.php', 'inc/auth.php', 'inc/content.php',
    'inc/db.php', 'inc/icons-data.php', 'inc/icons.php', 'inc/installer.php',
    'inc/layout.php', 'inc/mockups.php', 'inc/pages.php', 'inc/public_api.php',
    'inc/repo.php', 'inc/respond.php', 'inc/util.php',
    'assets/admin.css', 'assets/admin.js', 'assets/app.js', 'assets/favicon.svg', 'assets/style.css',
];
$apply = getenv('SARMAD_DEPLOY_APPLY') === '1';
$lock = null;
$zip = null;
$tmp = null;
$backups = [];
$written = [];
$exitCode = 0;
try {
    if (!extension_loaded('curl') || !class_exists('ZipArchive')) throw new RuntimeException('PHP CLI requires curl and zip');
    if (!is_dir($public) || is_link($public) || realpath($public) !== $public) throw new RuntimeException('Unexpected public_html path');
    if (!is_dir($state) && !mkdir($state, 0700, true)) throw new RuntimeException('Cannot create state directory');
    if (is_link($state) || realpath($state) !== $state) throw new RuntimeException('Unexpected state directory');
    $lock = fopen($state . '/deploy.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) throw new RuntimeException('Another deployment is running');
    $tmp = tempnam($state, 'archive-');
    if ($tmp === false) throw new RuntimeException('Cannot create temporary archive');
    $out = fopen($tmp, 'wb');
    if (!$out) throw new RuntimeException('Cannot open archive');
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_FILE => $out, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 4,
        CURLOPT_CONNECTTIMEOUT => 15, CURLOPT_TIMEOUT => 120, CURLOPT_FAILONERROR => true,
        CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_USERAGENT => 'Sarmad-deploy']);
    $ok = curl_exec($ch);
    $err = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch); fclose($out);
    if (!$ok || $status !== 200) throw new RuntimeException('Download failed: HTTP ' . $status . ' ' . $err);
    if (filesize($tmp) > 30 * 1024 * 1024) throw new RuntimeException('Archive too large');
    $zip = new ZipArchive();
    if ($zip->open($tmp) !== true) throw new RuntimeException('Invalid ZIP');
    $first = $zip->getNameIndex(0);
    if (!is_string($first) || !preg_match('~^[^/]+/$~', $first)) throw new RuntimeException('Unexpected archive root');
    $contents = [];
    foreach ($files as $file) {
        $dir = dirname($public . '/' . $file);
        if (!is_dir($dir) || is_link($dir) || realpath($dir) !== $dir) throw new RuntimeException('Unexpected destination directory: ' . $file);
        $dest = $public . '/' . $file;
        if (is_link($dest) || (file_exists($dest) && !is_file($dest))) throw new RuntimeException('Unexpected destination file: ' . $file);
        $stat = $zip->statName($first . $file);
        if ($stat === false || $stat['size'] > 2 * 1024 * 1024) throw new RuntimeException('Missing or oversized file: ' . $file);
        $contents[$file] = $zip->getFromName($first . $file);
        if ($contents[$file] === false || strlen($contents[$file]) !== $stat['size']) throw new RuntimeException('Cannot read archive file: ' . $file);
    }
    if (!$apply) {
        echo "DRY RUN OK: archive and " . count($files) . " paths checked; no site files changed.\n";
    } else {
        $backupDir = $state . '/backup-' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(4));
        if (!mkdir($backupDir, 0700)) throw new RuntimeException('Cannot create backup');
        foreach ($files as $file) {
            $dest = $public . '/' . $file;
            $backup = $backupDir . '/' . str_replace('/', '__', $file);
            $exists = is_file($dest);
            if ($exists && !copy($dest, $backup)) throw new RuntimeException('Backup failed: ' . $file);
            $backups[$file] = $exists ? $backup : null;
        }
        foreach ($files as $file) {
            $dest = $public . '/' . $file;
            $stage = tempnam(dirname($dest), '.sarmad-');
            if ($stage === false) throw new RuntimeException('Cannot stage: ' . $file);
            $bytes = file_put_contents($stage, $contents[$file], LOCK_EX);
            $mode = is_file($dest) ? (fileperms($dest) & 0777) : 0644;
            if ($bytes !== strlen($contents[$file]) || !chmod($stage, $mode) || !rename($stage, $dest)) {
                @unlink($stage); throw new RuntimeException('Cannot replace: ' . $file);
            }
            $written[] = $file;
        }
        // Only record a successful actual deployment, never a dry run.
        $statusFile = $state . '/status.json';
        $statusTemp = tempnam($state, 'status-');
        if ($statusTemp === false) throw new RuntimeException('Cannot stage status');
        $statusJson = json_encode([
            'deployed_at_utc' => gmdate('Y-m-d\TH:i:s\Z'),
            'archive_sha256' => hash_file('sha256', $tmp),
        ], JSON_UNESCAPED_SLASHES);
        if (!is_string($statusJson) || file_put_contents($statusTemp, $statusJson, LOCK_EX) !== strlen($statusJson) || !chmod($statusTemp, 0600) || !rename($statusTemp, $statusFile)) {
            @unlink($statusTemp);
            throw new RuntimeException('Cannot update deployment status');
        }
        echo "DEPLOY OK; backup: {$backupDir}\n";
    }
} catch (Throwable $e) {
    $restoreErrors = [];
    foreach (array_reverse($written) as $file) {
        $dest = $public . '/' . $file;
        if ($backups[$file] === null) { if (!@unlink($dest)) $restoreErrors[] = $file; }
        elseif (!@copy($backups[$file], $dest)) $restoreErrors[] = $file;
    }
    fwrite(STDERR, 'DEPLOY FAILED: ' . $e->getMessage() . ($restoreErrors ? '; RESTORE FAILED: ' . implode(', ', $restoreErrors) : '') . "\n");
    $exitCode = 1;
} finally {
    if ($zip instanceof ZipArchive) $zip->close();
    if (is_string($tmp) && is_file($tmp)) @unlink($tmp);
    if (is_resource($lock)) { flock($lock, LOCK_UN); fclose($lock); }
}

exit($exitCode);
