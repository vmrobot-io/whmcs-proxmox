<?php
namespace VMRobot;

final class Updater
{
    public static function getLocalVersionInfo(): array
    {
        $manifestVersion = '1.1.0';
        $manifestFile = dirname(__DIR__) . '/manifest.json';
        if (is_file($manifestFile)) {
            $manifest = json_decode((string)file_get_contents($manifestFile), true);
            if (is_array($manifest) && !empty($manifest['version']) && is_string($manifest['version'])) {
                $manifestVersion = trim($manifest['version']);
            }
        }

        $versionFile = dirname(__DIR__) . '/version.json';
        if (is_file($versionFile)) {
            $data = json_decode((string)file_get_contents($versionFile), true);
            if (is_array($data) && (!empty($data['version']) || !empty($data['build_date']))) {
                $buildDate = (string)($data['build_date'] ?? '02.12.2026');
                $version = is_string($data['version'] ?? null) && trim($data['version']) !== ''
                    ? trim($data['version'])
                    : $manifestVersion;
                return [
                    'version' => $version,
                    'build_date' => $buildDate,
                    'timestamp' => (int)($data['timestamp'] ?? strtotime(str_replace('.', '-', $buildDate))),
                    'package_sha256' => is_string($data['package_sha256'] ?? null) ? strtolower(trim($data['package_sha256'])) : '',
                ];
            }
        }
        return [
            'version' => $manifestVersion,
            'build_date' => '02.12.2026',
            'timestamp' => 1796198400,
            'package_sha256' => '',
        ];
    }

    public static function checkRemoteUpdate(): array
    {
        $local = self::getLocalVersionInfo();
        $manifestUrl = 'https://repo.vmrobot.io/modules/modules.json';

        $remoteData = null;
        if (function_exists('curl_init')) {
            $ch = curl_init($manifestUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 4,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_USERAGENT => 'VMRobot-WHMCS-Updater/1.1.0',
            ]);
            $response = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code === 200 && is_string($response)) {
                $remoteData = json_decode($response, true);
            }
        }

        $whmcsMod = is_array($remoteData) ? ($remoteData['modules']['whmcs'] ?? null) : null;
        $remoteDate = $whmcsMod['last_updated'] ?? ($whmcsMod['date'] ?? null);
        $remoteTimestamp = (int)($whmcsMod['timestamp'] ?? 0);
        $downloadUrl = $whmcsMod['download_url'] ?? 'https://repo.vmrobot.io/modules/whmcs-vmrobot-proxmox.zip';
        $remoteSha = strtolower(trim((string)($whmcsMod['sha256'] ?? '')));
        if ($downloadUrl !== 'https://repo.vmrobot.io/modules/whmcs-vmrobot-proxmox.zip') {
            $downloadUrl = 'https://repo.vmrobot.io/modules/whmcs-vmrobot-proxmox.zip';
            $remoteTimestamp = 0; $remoteSha = ''; $remoteData = null;
        }
        $remoteVersion = is_string($whmcsMod['version'] ?? null) && trim($whmcsMod['version']) !== ''
            ? trim($whmcsMod['version'])
            : $local['version'];

        if ($remoteTimestamp <= 0 && $remoteDate) {
            $remoteTimestamp = (int)strtotime(str_replace('.', '-', (string)$remoteDate));
        }

        // Fallback: check filetime via HTTP HEAD
        if ($remoteTimestamp <= 0 && function_exists('curl_init')) {
            $ch = curl_init($downloadUrl);
            curl_setopt_array($ch, [
                CURLOPT_NOBODY => true,
                CURLOPT_FILETIME => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 4,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_FOLLOWLOCATION => false,
            ]);
            curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $filetime = curl_getinfo($ch, CURLINFO_FILETIME);
            curl_close($ch);
            if ($code === 200 && $filetime > 0) {
                $remoteTimestamp = $filetime;
                $remoteDate = date('d.m.Y', $filetime);
            }
        }

        $hasUpdate = self::isRemoteNewer($local, [
            'version' => $remoteVersion,
            'timestamp' => $remoteTimestamp,
            'sha256' => $remoteSha,
        ]);

        return [
            'has_update' => $hasUpdate,
            'local_version' => $local['version'],
            'local_date' => $local['build_date'],
            'remote_date' => $remoteDate ?: $local['build_date'],
            'remote_version' => $remoteVersion,
            'download_url' => $downloadUrl,
            'sha256' => $remoteSha,
            'remote_timestamp' => $remoteTimestamp,
            'repo_status' => is_array($remoteData) ? 'ONLINE' : 'FALLBACK',
        ];
    }

    public static function isRemoteNewer(array $local, array $remote): bool
    {
        $localVersion = ltrim(trim((string)($local['version'] ?? '0.0.0')), 'vV');
        $remoteVersion = ltrim(trim((string)($remote['version'] ?? '')), 'vV');

        if ($remoteVersion !== '' && $localVersion !== '') {
            $cmp = version_compare($remoteVersion, $localVersion);
            if ($cmp > 0) return true;
            if ($cmp < 0) return false;
        }

        // Same semantic version: compare verified package SHA-256 first if recorded locally.
        $localSha = strtolower(trim((string)($local['package_sha256'] ?? '')));
        $remoteSha = strtolower(trim((string)($remote['sha256'] ?? '')));
        if ($localSha !== '' && $remoteSha !== '' && preg_match('/^[a-f0-9]{64}$/D', $remoteSha)) {
            return !hash_equals($localSha, $remoteSha);
        }

        // Ignore small manifest-vs-ZIP build timestamp skew (<= 300s) for identical versions.
        $localTs = (int)($local['timestamp'] ?? 0);
        $remoteTs = (int)($remote['timestamp'] ?? 0);
        return $remoteTs > 0 && $remoteTs > ($localTs + 300);
    }

    public static function applyFromRepo(?string $downloadUrl = null): array
    {
        $target = dirname(__DIR__);
        $url = $downloadUrl ?: 'https://repo.vmrobot.io/modules/whmcs-vmrobot-proxmox.zip';
        if ($url !== 'https://repo.vmrobot.io/modules/whmcs-vmrobot-proxmox.zip') throw new \RuntimeException('Untrusted update URL.');
        $verified = self::checkRemoteUpdate();
        if ($verified['repo_status'] !== 'ONLINE' || !preg_match('/^[a-f0-9]{64}$/iD',(string)$verified['sha256'])) {
            throw new \RuntimeException('Verified update manifest is unavailable.');
        }
        $tempDir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'vmrobot-whmcs-update-' . bin2hex(random_bytes(6));
        if (!mkdir($tempDir, 0700, true)) throw new \RuntimeException('Cannot create temporary directory.');

        $zipPath = $tempDir . '/package.zip';
        $extractDir = $tempDir . '/extract';
        $rollback = [];

        try {
            $fp = fopen($zipPath, 'w+');
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_FILE => $fp,
                CURLOPT_TIMEOUT => 25,
                CURLOPT_CONNECTTIMEOUT => 6,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
                CURLOPT_MAXFILESIZE => 8 * 1024 * 1024,
                CURLOPT_USERAGENT => 'VMRobot-WHMCS-Updater/1.1.0',
            ]);
            $success = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            fclose($fp);

            if (!$success || $httpCode !== 200 || filesize($zipPath) < 1000) {
                throw new \RuntimeException('WHMCS module download failed (HTTP ' . $httpCode . ')');
            }

            $zip = new \ZipArchive();
            if (filesize($zipPath) > 8*1024*1024 || !hash_equals(strtolower((string)$verified['sha256']),hash_file('sha256',$zipPath))) {
                throw new \RuntimeException('Update SHA-256 mismatch or package size exceeded.');
            }
            if ($zip->open($zipPath) !== true) throw new \RuntimeException('Invalid zip archive.');
            $entries = [];
            for ($i=0;$i<$zip->numFiles;$i++) {
                $stat=$zip->statIndex($i);$ops=0;$attributes=0;$zip->getExternalAttributesIndex($i,$ops,$attributes);
                $stat['mode']=$ops===3?($attributes>>16):0;$entries[]=$stat;
            }
            self::validateEntries($entries);
            mkdir($extractDir, 0700, true);
            if (!$zip->extractTo($extractDir)) { $zip->close(); throw new \RuntimeException('Update extraction failed.'); }
            $zip->close();

            $sourceDir = $extractDir;
            if (is_dir($extractDir . '/modules/servers/vmrobot')) {
                $sourceDir = $extractDir . '/modules/servers/vmrobot';
            } elseif (is_dir($extractDir . '/vmrobot')) {
                $sourceDir = $extractDir . '/vmrobot';
            }
            if ($sourceDir === $extractDir) throw new \RuntimeException('Update module directory missing.');

            $written = 0;
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($sourceDir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::SELF_FIRST);
            foreach ($iterator as $item) {
                $rel = str_replace('\\', '/', substr($item->getPathname(), strlen($sourceDir) + 1));
                if (empty($rel) || str_contains($rel, '..')) continue;
                $dst = $target . '/' . $rel;
                for($guard=$dst;$guard!==$target;$guard=dirname($guard)) {
                    if(is_link($guard)) throw new \RuntimeException('Update destination contains a symbolic link.');
                }
                if ($item->isDir()) {
                    if (!is_dir($dst)) mkdir($dst, 0755, true);
                } else {
                    $rollback[$dst] = is_file($dst) ? file_get_contents($dst) : null;
                    if ($rollback[$dst] === false) throw new \RuntimeException('Existing module file cannot be backed up.');
                    self::replaceFile($dst, (string)file_get_contents($item->getPathname()));
                    $written++;
                    if (function_exists('opcache_invalidate')) opcache_invalidate($dst, true);
                }
            }

            $hookSource=$extractDir.'/includes/hooks/vmrobot_checkout.php';
            if(is_file($hookSource)) {
                $hookDir=dirname($target,3).'/includes/hooks';
                if(!is_dir($hookDir)||is_link($hookDir)||is_link($hookDir.'/vmrobot_checkout.php')) throw new \RuntimeException('Native hook directory unavailable.');
                $hookFile=$hookDir.'/vmrobot_checkout.php';
                $rollback[$hookFile]=is_file($hookFile)?file_get_contents($hookFile):null;
                if($rollback[$hookFile]===false)throw new \RuntimeException('Existing hook cannot be backed up.');
                self::replaceFile($hookFile,(string)file_get_contents($hookSource));
                if(function_exists('opcache_invalidate'))opcache_invalidate($hookDir.'/vmrobot_checkout.php',true);
                $written++;
            }

            $check = $verified;
            $pkgVersion = '';
            $pkgBuildDate = '';
            $pkgTimestamp = 0;
            if (is_file($sourceDir . '/version.json')) {
                $pkgMeta = json_decode((string)file_get_contents($sourceDir . '/version.json'), true);
                if (is_array($pkgMeta)) {
                    $pkgVersion = trim((string)($pkgMeta['version'] ?? ''));
                    $pkgBuildDate = trim((string)($pkgMeta['build_date'] ?? ''));
                    $pkgTimestamp = (int)($pkgMeta['timestamp'] ?? 0);
                }
            }
            if ($pkgVersion === '' && is_file($sourceDir . '/manifest.json')) {
                $pkgManifest = json_decode((string)file_get_contents($sourceDir . '/manifest.json'), true);
                if (is_array($pkgManifest)) {
                    $pkgVersion = trim((string)($pkgManifest['version'] ?? ''));
                }
            }
            $newVersion = $pkgVersion !== '' ? $pkgVersion : (trim((string)($check['remote_version'] ?? '')) ?: '1.1.0');
            $newDate = $check['remote_date'] ?: ($pkgBuildDate ?: date('d.m.Y'));
            $newTimestamp = max((int)$check['remote_timestamp'], $pkgTimestamp, time());
            $versionPayload = [
                'version' => $newVersion,
                'build_date' => $newDate,
                'timestamp' => $newTimestamp,
                'package_sha256' => strtolower((string)$check['sha256']),
            ];
            $rollback[$target . '/version.json'] = $rollback[$target . '/version.json'] ?? (is_file($target . '/version.json') ? file_get_contents($target . '/version.json') : null);
            self::replaceFile($target . '/version.json', json_encode($versionPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return [
                'status' => 'successful',
                'version' => $newVersion,
                'build_date' => $newDate,
                'files_updated' => $written,
            ];
        } catch (\Throwable $error) {
            foreach(array_reverse($rollback,true) as $file=>$original) {
                if($original===null) { if(is_file($file))@unlink($file); }
                else self::replaceFile($file,$original);
                if(function_exists('opcache_invalidate'))opcache_invalidate($file,true);
            }
            throw $error;
        } finally {
            if (is_dir($tempDir)) {
                $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($tempDir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
                foreach ($it as $f) { $f->isDir() ? @rmdir($f->getRealPath()) : @unlink($f->getRealPath()); }
                @rmdir($tempDir);
            }
        }
    }

    private static function replaceFile(string $path, string $data): void
    {
        $stage=$path.'.vmrobot-update-'.bin2hex(random_bytes(12));
        try {
            if(file_put_contents($stage,$data,LOCK_EX)!==strlen($data))throw new \RuntimeException('Update staging failed.');
            chmod($stage,0644);
            if(!rename($stage,$path))throw new \RuntimeException('Update activation failed.');
        }finally{if(is_file($stage))@unlink($stage);}
    }

    public static function validateEntries(array $entries): void
    {
        if(count($entries)>200)throw new \RuntimeException('Too many update files.');
        $seen=[];$bytes=0;
        foreach($entries as $entry) {
            $name=(string)($entry['name']??'');$size=(int)($entry['size']??-1);$mode=(int)($entry['mode']??0)&0170000;
            if($name===''||str_contains($name,'\\')||preg_match('/[\x00-\x20:]/',$name)||str_starts_with($name,'/')
                ||preg_match('#(?:^|/)\.{1,2}(?:/|$)#',$name)||isset($seen[strtolower($name)]))throw new \RuntimeException('Unsafe ZIP path.');
            if(!str_starts_with($name,'modules/servers/vmrobot/')&&$name!=='includes/hooks/vmrobot_checkout.php')throw new \RuntimeException('ZIP file outside module scope.');
            $isDirEntry = ($mode === 0040000 && str_ends_with($name, '/'));
            if($mode!==0&&$mode!==0100000&&!$isDirEntry)throw new \RuntimeException('ZIP contains a link or special file.');
            if($size<0||$size>2*1024*1024||($bytes+=$size)>16*1024*1024)throw new \RuntimeException('ZIP size exceeded.');
            $seen[strtolower($name)]=true;
        }
        foreach(['modules/servers/vmrobot/vmrobot.php','modules/servers/vmrobot/hooks.php','modules/servers/vmrobot/lib/Api.php'] as $required)
            if(!isset($seen[strtolower($required)]))throw new \RuntimeException('Incomplete update package.');
    }
}
