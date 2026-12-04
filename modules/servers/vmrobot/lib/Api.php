<?php

namespace VMRobot;

/**
 * VMRobot API Client
 *
 * Tüm HTTP isteklerini yönetir. cURL tabanlı, exception fırlatmaz;
 * ['success' => bool, 'data' => ..., 'error' => string, 'httpCode' => int] döner.
 */
class Api
{
    /** @var string */
    private $apiKey;

    /** @var string */
    private $baseUrl = '';

    /** @var int saniye cinsinden bağlantı zaman aşımı */
    private $timeout = 15;

    /** @var array Runtime cache */
    private $runtimeCache = [];

    private $configurationError = '';

    /**
     * @param string $apiKey  Bearer token
     * @param string $baseUrl Örn: https://customer.vmrobot.io
     */
    public function __construct($apiKey, $baseUrl = 'https://customer.vmrobot.io')
    {
        $key = trim((string)$apiKey, " \t\n\r\0\x0B\"'");
        $key = preg_replace('/^Bearer\s+/i', '', $key);
        $this->apiKey  = trim($key);
        if (preg_match('/[\x00-\x20\x7f]/', $this->apiKey)) {
            $this->configurationError = 'API token contains invalid characters.';
        }

        $url = trim((string)$baseUrl, " \t\n\r\0\x0B/");
        if (!empty($url) && !preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        $url = !empty($url) ? rtrim($url, '/') : 'https://customer.vmrobot.io';
        $parts = parse_url($url);
        if (!$parts || strtolower($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])
            || preg_match('/[\x00-\x20\x7f]/', $url)) {
            $this->configurationError = 'API URL must use HTTPS without credentials, query or fragment.';
        }
        $url = preg_replace('#(?:/api/v1)+$#i', '', $url);
        $this->baseUrl = rtrim($url, '/') . '/api/v1';
    }

    // -------------------------------------------------------------------------
    // Temel HTTP & Önbellekleme Yöntemleri
    // -------------------------------------------------------------------------

    public function get($path, array $params = [])
    {
        $url = $this->baseUrl . $path;
        if (!empty($params)) {
            $url .= (strpos($url, '?') !== false ? '&' : '?') . http_build_query($params);
        }
        return $this->request('GET', $url);
    }

    /**
     * TTL süresi boyunca GET yanıtını önbellekte tutar.
     */
    public function getCached($path, array $params = [], $ttl = 300)
    {
        // Service data may contain passwords and must always be fetched fresh.
        if (preg_match('#^/(?:machines|rdns|activity-logs)(?:/|$)#', $path)) return $this->get($path, $params);
        $cacheKey = md5($this->apiKey . '|' . $this->baseUrl . '|' . $path . '|' . serialize($params));
        $now = time();

        if (isset($this->runtimeCache[$cacheKey])) {
            $entry = $this->runtimeCache[$cacheKey];
            if ($now - $entry['time'] < $ttl) {
                return $entry['response'];
            }
        }

        $res = $this->get($path, $params);
        if ($res['success']) {
            $this->runtimeCache[$cacheKey] = [
                'time'     => $now,
                'response' => $res,
            ];
        }

        return $res;
    }

    public function post($path, array $data = [])
    {
        return $this->request('POST', $this->baseUrl . $path, $data);
    }

    public function put($path, array $data = [])
    {
        return $this->request('PUT', $this->baseUrl . $path, $data);
    }

    public function delete($path, array $data = [])
    {
        return $this->request('DELETE', $this->baseUrl . $path, $data);
    }

    // -------------------------------------------------------------------------
    // Kimlik Doğrulama & Kullanıcı Bilgisi
    // -------------------------------------------------------------------------

    public function me()
    {
        return $this->get('/auth/me');
    }

    public function getMe()
    {
        return $this->get('/auth/me');
    }

    // -------------------------------------------------------------------------
    // Kaynaklar & Lisans
    // -------------------------------------------------------------------------

    public function ping()
    {
        return $this->get('/ping');
    }

    public function getLicense($fresh = false)
    {
        return $fresh ? $this->get('/license', ['fresh' => 1]) : $this->getCached('/license', ['fresh' => 0], 300);
    }

    public function getOverview()
    {
        return $this->getCached('/overview', [], 120);
    }

    /**
     * Birden fazla GET isteğini asenkron / eşzamanlı (cURL Multi) çalıştırır.
     *
     * @param  array $requests ['key1' => '/connections', 'key2' => '/connections/xyz/templates']
     * @return array           ['key1' => ['success' => ...], 'key2' => ['success' => ...]]
     */
    public function multiGet(array $requests)
    {
        if (empty($requests)) {
            return [];
        }

        $results = [];
        if ($this->configurationError !== '' || empty($this->apiKey) || !function_exists('curl_multi_init')) {
            foreach ($requests as $k => $path) {
                $results[$k] = $this->failure($this->configurationError ?: 'API token or cURL extension is unavailable.');
            }
            return $results;
        }

        $mh = curl_multi_init();
        $handles = [];
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
        ];

        foreach ($requests as $k => $path) {
            $url = $this->baseUrl . $path;
            if (!$this->validRequestUrl($url)) {
                $results[$k] = $this->failure('Invalid API request URL.', 400);
                continue;
            }
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 6,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_IPRESOLVE      => defined('CURL_IPRESOLVE_V4') ? CURL_IPRESOLVE_V4 : 1,
                CURLOPT_TCP_KEEPALIVE  => 1,
                CURLOPT_TCP_KEEPIDLE   => 120,
                CURLOPT_HTTPHEADER     => $headers,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
            ]);
            curl_multi_add_handle($mh, $ch);
            $handles[$k] = ['ch' => $ch, 'url' => $url];
        }

        $running = null;
        do {
            $status = curl_multi_exec($mh, $running);
            if ($running > 0) {
                curl_multi_select($mh, 0.1);
            }
        } while ($running > 0 && $status === CURLM_OK);

        foreach ($handles as $k => $info) {
            $ch = $info['ch'];
            $url = $info['url'];
            $rawResponse = curl_multi_getcontent($ch);
            $httpCode    = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError   = curl_error($ch);

            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);

            $results[$k] = $this->processResponse($rawResponse, $httpCode, $curlError, 'GET', $url, []);
        }

        curl_multi_close($mh);
        return $results;
    }

    // -------------------------------------------------------------------------
    // Bağlantılar
    // -------------------------------------------------------------------------

    public function getConnections($useCache = true)
    {
        return $useCache ? $this->getCached('/connections', [], 300) : $this->get('/connections');
    }

    public function getNodes($connectionId)
    {
        return $this->getCached('/connections/' . rawurlencode($connectionId) . '/nodes', [], 300);
    }

    public function getStorages($connectionId)
    {
        return $this->getCached('/connections/' . rawurlencode($connectionId) . '/storages', [], 300);
    }

    public function getBridges($connectionId)
    {
        return $this->getCached('/connections/' . rawurlencode($connectionId) . '/bridges', [], 300);
    }

    // -------------------------------------------------------------------------
    // Şablonlar
    // -------------------------------------------------------------------------

    public function getTemplates($connectionId = null, $useCache = true)
    {
        if (empty($connectionId)) {
            return ['success' => false, 'data' => [], 'error' => 'Bağlantı ID (connection_id) bulunamadı.', 'httpCode' => 0];
        }

        $path = '/connections/' . rawurlencode($connectionId) . '/templates';
        return $useCache ? $this->getCached($path, [], 300) : $this->get($path);
    }

    public function getPools($useCache = true)
    {
        return $useCache ? $this->getCached('/pools', [], 300) : $this->get('/pools');
    }

    public function getResourcePools($useCache = true)
    {
        return $this->getPools($useCache);
    }

    public function getPlans($useCache = true)
    {
        return $useCache ? $this->getCached('/plans', [], 300) : $this->get('/plans');
    }

    // -------------------------------------------------------------------------
    // Sanal Sunucular (Machines)
    // -------------------------------------------------------------------------

    public function getMachines($page = 1, $perPage = 100, $useCache = false)
    {
        $params = ['page' => $page, 'per_page' => $perPage];
        return $useCache ? $this->getCached('/machines', $params, 15) : $this->get('/machines', $params);
    }

    public function getMachine($machineId, $useCache = false)
    {
        $path = '/machines/' . rawurlencode($machineId);
        return $useCache ? $this->getCached($path, [], 5) : $this->get($path);
    }

    /**
     * Sunucu oluşturur.
     *
     * @param array $data
     */
    public function createMachine(array $data)
    {
        return $this->post('/machines', $data);
    }

    /**
     * Sunucu güç aksiyonu
     *
     * @param string $machineId UUID
     * @param string $action    start|stop|shutdown|reboot
     */
    public function powerAction($machineId, $action)
    {
        $allowed = ['start', 'stop', 'shutdown', 'reboot'];
        if (!in_array($action, $allowed, true)) {
            return ['success' => false, 'data' => null, 'error' => 'Geçersiz güç aksiyonu: ' . $action, 'httpCode' => 0];
        }
        return $this->post('/machines/' . rawurlencode($machineId) . '/power/' . $action);
    }

    /**
     * Kaynak güncelleme (CPU / RAM / Disk)
     *
     * @param string $machineId UUID
     * @param array  $data      {cores, memory_mb, disk_gb}
     */
    public function updateResources($machineId, array $data)
    {
        return $this->put('/machines/' . rawurlencode($machineId) . '/resources', $data);
    }

    /**
     * Sunucu şifresi değiştirme
     *
     * @param string $machineId UUID
     * @param string $password  8-64 karakter
     */
    public function changePassword($machineId, $password)
    {
        return $this->put('/machines/' . rawurlencode($machineId) . '/password', ['password' => $password]);
    }

    /**
     * Sunucuyu yeniden kur (OS Reinstall)
     *
     * @param string      $machineId  UUID
     * @param string|null $templateId UUID veya null
     * @param string|null $password   8-64 karakter veya null
     */
    public function reinstall($machineId, $templateId = null, $password = null)
    {
        $data = ['confirm' => true];
        if ($templateId) {
            $data['template_id'] = $templateId;
        }
        if ($password) {
            $data['password'] = $password;
        }
        return $this->post('/machines/' . rawurlencode($machineId) . '/reinstall', $data);
    }

    /**
     * Sunucuyu kalıcı olarak sil
     *
     * @param string $machineId UUID
     */
    public function deleteMachine($machineId)
    {
        return $this->delete('/machines/' . rawurlencode($machineId));
    }

    /**
     * VNC / Web Konsol URL oturumu ve güvenlik bileti oluşturur
     *
     * @param string      $machineId UUID
     * @param string|null $clientIp  Kullanıcının IP adresi (güvenlik doğrulaması için)
     * @return array      ['success' => bool, 'data' => ['url' => string, 'expires_in' => int], 'error' => string]
     */
    public function openConsole($machineId, $clientIp = null)
    {
        $payload = [];
        if (!empty($clientIp)) {
            $payload['client_ip'] = $clientIp;
        }
        $res = $this->post('/machines/' . rawurlencode($machineId) . '/console', $payload);
        if (!$res['success'] && (($res['httpCode'] ?? 0) === 404)) {
            $res = $this->post('/machines/' . rawurlencode($machineId) . '/vnc', $payload);
        }
        return $res;
    }

    /**
     * Sanal sunucu canlı metrik ve 24 saatlik telemetri verilerini çeker
     *
     * @param string $machineId UUID
     * @return array ['success' => bool, 'data' => ['runtime' => array, 'points' => array], 'error' => string]
     */
    public function getMetrics($machineId)
    {
        return $this->get('/machines/' . rawurlencode($machineId) . '/metrics');
    }

    // -------------------------------------------------------------------------
    // IP Havuzu & Adres Yönetimi
    // -------------------------------------------------------------------------

    public function getIpAddresses($page = 1, $perPage = 50)
    {
        return $this->get('/ip-addresses', ['page' => (int)$page, 'per_page' => (int)$perPage]);
    }

    public function addIpAddress($connectionId, array $data)
    {
        return $this->post('/connections/' . rawurlencode($connectionId) . '/ip-addresses', $data);
    }

    public function deleteIpAddress($addressId)
    {
        return $this->delete('/ip-addresses/' . rawurlencode($addressId));
    }

    // -------------------------------------------------------------------------
    // Snapshotlar (Anlık Görüntüler)
    // -------------------------------------------------------------------------

    public function getSnapshots($machineId, $useCache = false)
    {
        $path = '/machines/' . rawurlencode($machineId) . '/snapshots';
        return $useCache ? $this->getCached($path, [], 30) : $this->get($path);
    }

    public function createSnapshot($machineId, array $data)
    {
        return $this->post('/machines/' . rawurlencode($machineId) . '/snapshots', $data);
    }

    public function rollbackSnapshot($machineId, $snapshotName)
    {
        return $this->post('/machines/' . rawurlencode($machineId) . '/snapshots/' . rawurlencode($snapshotName) . '/rollback', [
            'confirm' => true,
        ]);
    }

    public function deleteSnapshot($machineId, $snapshotName)
    {
        return $this->delete('/machines/' . rawurlencode($machineId) . '/snapshots/' . rawurlencode($snapshotName));
    }

    // -------------------------------------------------------------------------
    // Yedekleme & Backups
    // -------------------------------------------------------------------------

    public function getMachineBackups($machineId, $useCache = true)
    {
        $path = '/machines/' . rawurlencode($machineId) . '/backups';
        return $useCache ? $this->getCached($path, [], 60) : $this->get($path);
    }

    public function createBackup($machineId, array $data = [])
    {
        return $this->post('/machines/' . rawurlencode($machineId) . '/backups', $data);
    }

    public function restoreBackup($machineId, $recordId)
    {
        return $this->post('/machines/' . rawurlencode($machineId) . '/backups/' . rawurlencode($recordId) . '/restore', [
            'confirm' => true,
        ]);
    }

    public function deleteBackup($machineId, $recordId)
    {
        return $this->delete('/machines/' . rawurlencode($machineId) . '/backups/' . rawurlencode($recordId));
    }

    public function getBackupTargets($useCache = true)
    {
        return $useCache ? $this->getCached('/backup/targets', [], 300) : $this->get('/backup/targets');
    }

    public function refreshBackupTarget($targetId)
    {
        return $this->post('/backup/targets/' . rawurlencode($targetId) . '/refresh');
    }

    public function getBackupSchedules($useCache = true)
    {
        return $useCache ? $this->getCached('/backup/schedules', [], 120) : $this->get('/backup/schedules');
    }

    public function runBackupSchedule($scheduleId)
    {
        return $this->post('/backup/schedules/' . rawurlencode($scheduleId) . '/run');
    }

    public function getBackupRecords($page = 1, $perPage = 25)
    {
        return $this->get('/backup/records', ['page' => (int)$page, 'per_page' => (int)$perPage]);
    }

    // -------------------------------------------------------------------------
    // Reverse DNS (rDNS / PTR)
    // -------------------------------------------------------------------------

    public function getRdns($useCache = false)
    {
        return $useCache ? $this->getCached('/rdns', [], 60) : $this->get('/rdns');
    }

    public function updateRdns($addressId, $ptr)
    {
        return $this->put('/rdns/' . rawurlencode($addressId), [
            'hostname' => trim((string)$ptr),
        ]);
    }

    // -------------------------------------------------------------------------
    // İşlem Geçmişi (Activity Logs)
    // -------------------------------------------------------------------------

    public function getActivityLogs($page = 1, $perPage = 30, $machineId = null)
    {
        if (empty($machineId)) return $this->failure('A machine UUID is required for service activity logs.', 400);
        return $this->getMachineActivityLogs($machineId, $page, $perPage);
    }

    public function getMachineActivityLogs($machineId, $page = 1, $perPage = 30)
    {
        if (!Helpers::isUuid($machineId)) return $this->failure('A valid machine UUID is required.',400);
        $res = $this->get('/activity-logs', [
            'machine_id' => $machineId,
            'page' => max(1, (int)$page), 'per_page' => max(1, min(100, (int)$perPage)),
        ]);
        if (!$res['success']) return $res;
        $rows = $res['data'] ?? [];
        foreach (['logs', 'entries', 'items', 'data'] as $key) {
            if (isset($rows[$key]) && is_array($rows[$key])) { $rows = $rows[$key]; break; }
        }
        $res['data'] = ['logs' => array_values(array_filter(is_array($rows) ? $rows : [], static function ($row) use ($machineId) {
            return is_array($row) && isset($row['machine_id']) && (string)$row['machine_id'] === (string)$machineId;
        }))];
        return $res;
    }

    // -------------------------------------------------------------------------
    // Sistem & Yönetim (KSM, Modüller, Branding)
    // -------------------------------------------------------------------------

    public function getConnectionKsm($connectionId)
    {
        return $this->get('/connections/' . rawurlencode($connectionId) . '/ksm');
    }

    public function updateConnectionKsm($connectionId, $enabled)
    {
        return $this->put('/connections/' . rawurlencode($connectionId) . '/ksm', [
            'enabled' => (bool)$enabled,
        ]);
    }

    public function getModules($useCache = true)
    {
        return $useCache ? $this->getCached('/modules', [], 300) : $this->get('/modules');
    }

    public function testModule($moduleId)
    {
        return $this->post('/modules/' . rawurlencode($moduleId) . '/test');
    }

    public function updateModule($moduleId, array $data)
    {
        return $this->put('/modules/' . rawurlencode($moduleId), $data);
    }

    public function getBranding($useCache = true)
    {
        return $useCache ? $this->getCached('/branding', [], 300) : $this->get('/branding');
    }

    public function updateBranding(array $data)
    {
        return $this->put('/branding', $data);
    }

    // -------------------------------------------------------------------------
    // İç HTTP İstemcisi & Hata Yönetimi
    // -------------------------------------------------------------------------

    private function failure($message, $httpCode = 0, $errorCode = '')
    {
        return ['success' => false, 'data' => null, 'error' => $message, 'error_code' => $errorCode, 'httpCode' => (int)$httpCode];
    }

    private function validRequestUrl($url)
    {
        $base = (string)$this->baseUrl;
        if ($base === '' || strpos((string)$url, $base . '/') !== 0 || preg_match('/[\x00-\x20\x7f]/', (string)$url)) return false;
        $path = substr((string)$url, strlen($base));
        $decodedPath = rawurldecode(explode('?', $path, 2)[0]);
        if (strpos($decodedPath, '\\') !== false || strpos($path, '#') !== false
            || preg_match('#(?:^|/)\.{1,2}(?:/|$)#', $decodedPath)) return false;
        if (preg_match('#^/machines/([^/?]+)#', $path, $match)
            && !preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/i', rawurldecode($match[1]))) return false;
        return true;
    }

    protected function transport($method, $url, $jsonPayload)
    {
        if (!function_exists('curl_init')) return ['raw' => false, 'code' => 0, 'error' => 'cURL extension is unavailable.'];
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json',
                'User-Agent: VMRobot-WHMCS-Module/1.1.0', 'Authorization: Bearer ' . $this->apiKey],
            CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        ]);
        if ($method !== 'GET' && $jsonPayload !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
        $wire = ['raw' => curl_exec($ch), 'code' => (int)curl_getinfo($ch, CURLINFO_HTTP_CODE), 'error' => curl_error($ch)];
        curl_close($ch);
        return $wire;
    }

    /**
     * Temel cURL isteği ve logModuleCall entegrasyonu
     *
     * @param  string     $method GET|POST|PUT|DELETE
     * @param  string     $url
     * @param  array|null $body
     * @return array      ['success' => bool, 'data' => mixed, 'error' => string, 'httpCode' => int]
     */
    private function request($method, $url, ?array $body = null)
    {
        if ($this->configurationError !== '') return $this->failure($this->configurationError);
        if (!$this->validRequestUrl($url)) return $this->failure('Invalid API request URL or machine UUID.', 400);
        if (empty($this->apiKey)) {
            return [
                'success'    => false,
                'data'       => null,
                'error'      => 'VMRobot API Key (Bearer Token) tanımlanmamış.',
                'error_code' => 'unauthenticated',
                'httpCode'   => 0,
            ];
        }

        $method = strtoupper($method);
        if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE'], true)) return $this->failure('Invalid API request method.', 400);
        $jsonPayload = ($body !== null) ? json_encode($body) : null;
        if ($body !== null && $jsonPayload === false) return $this->failure('API request could not be encoded as JSON.', 400);
        // Even a timeout can occur after a mutation was applied remotely. Never replay it.
        if ($method !== 'GET') $this->runtimeCache = [];
        $savedTimeout = $this->timeout;
        if (preg_match('#/machines/[^/]+/backups(?:/|$)#', (string)parse_url($url, PHP_URL_PATH))) $this->timeout = 55;
        try { $wire = $this->transport($method, $url, $jsonPayload); }
        catch (\Throwable $e) { $wire = ['raw' => false, 'code' => 0, 'error' => 'API connection failed.']; }
        finally { $this->timeout = $savedTimeout; }
        return $this->processResponse($wire['raw'], $wire['code'], $wire['error'], $method, $url, $body);
    }

    /**
     * cURL yanıtını ayrıştırır, loglar ve standardize eder.
     */
    private function processResponse($rawResponse, $httpCode, $curlError, $method, $url, $body = null)
    {
        $decoded = json_decode((string)$rawResponse, true);
        $validJson = json_last_error() === JSON_ERROR_NONE && is_array($decoded);
        // WHMCS Module Logging: never store credentials, console tickets, or raw provider responses.
        if (function_exists('logModuleCall')) {
            try {
                logModuleCall('vmrobot', $method . ' ' . parse_url($url, PHP_URL_PATH),
                    ['method' => $method], ['http_code' => (int)$httpCode, 'transport_ok' => empty($curlError), 'valid_json' => $validJson],
                    ['http_code' => (int)$httpCode], []);
            } catch (\Throwable $e) { /* A logger failure must never cause a mutation to be replayed. */ }
        }

        if ($rawResponse === false) {
            return [
                'success'    => false,
                'data'       => null,
                'error'      => 'VMRobot API connection failed.',
                'error_code' => 'connection_failed',
                'httpCode'   => 0,
            ];
        }

        if (!$validJson) return $this->failure('VMRobot returned an invalid JSON response.', $httpCode, 'invalid_json');
        if (!empty($curlError)) return $this->failure('VMRobot API connection failed.', $httpCode, 'connection_failed');
        if ($httpCode < 200 || $httpCode >= 300 || !empty($decoded['error']) || !empty($decoded['errors'])
            || (array_key_exists('success', $decoded) && $decoded['success'] !== true)
            || (isset($decoded['status']) && in_array($decoded['status'], [false, 'error', 'failed', 'failure'], true))) {
            $fieldErrors = [];

            if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
                foreach ($decoded['errors'] as $field => $errList) {
                    $fieldErrors[] = $field . ': ' . (is_array($errList) ? implode(', ', $errList) : (string)$errList);
                }
            }

            if (!empty($decoded['error']['errors']) && is_array($decoded['error']['errors'])) {
                foreach ($decoded['error']['errors'] as $field => $errList) {
                    $fieldErrors[] = $field . ': ' . (is_array($errList) ? implode(', ', $errList) : (string)$errList);
                }
            }

            $errorCode = '';
            if (isset($decoded['error']['code']) && is_string($decoded['error']['code'])) {
                $errorCode = strtolower(trim($decoded['error']['code']));
            } elseif (isset($decoded['code']) && is_string($decoded['code'])) {
                $errorCode = strtolower(trim($decoded['code']));
            } elseif (isset($decoded['error']) && is_string($decoded['error'])) {
                $errorCode = strtolower(trim($decoded['error']));
            }

            $mainMsg = '';
            if (!empty($decoded['error']['message']) && is_string($decoded['error']['message'])) {
                $mainMsg = $decoded['error']['message'];
            } elseif (!empty($decoded['error']) && is_string($decoded['error'])) {
                $mainMsg = $decoded['error'];
            } elseif (!empty($decoded['message']) && is_string($decoded['message'])) {
                $mainMsg = $decoded['message'];
            }

            if (!empty($fieldErrors)) {
                $errorMessage = implode(' | ', $fieldErrors);
            } elseif (!empty($mainMsg)) {
                $errorMessage = $mainMsg;
            } elseif ($errorCode !== '') {
                $errorMessage = Helpers::translateError($errorCode);
            } else {
                $errorMessage = 'HTTP ' . $httpCode . ' Doğrulama Hatası';
            }

            return [
                'success'    => false,
                'data'       => $decoded,
                'error'      => $errorMessage,
                'error_code' => $errorCode,
                'httpCode'   => $httpCode,
            ];
        }

        return [
            'success'    => true,
            'data'       => $decoded['data'] ?? $decoded,
            'error'      => null,
            'error_code' => '',
            'httpCode'   => $httpCode,
        ];
    }

    /**
     * Loglama için hassas verileri (parola, API key, token vb.) güvenli şekilde maskeler.
     *
     * @param  mixed $data
     * @param  array &$collectedSecrets
     * @return mixed
     */
    private function maskSensitiveData($data, array &$collectedSecrets = [])
    {
        if (!is_array($data)) {
            return $data;
        }

        static $sensitiveKeys = [
            'password' => true,
            'ci_password' => true,
            'new_password' => true,
            'vmr_new_password' => true,
            'reinstall_password' => true,
            'vmr_reinstall_password' => true,
            'password_confirmation' => true,
            'token' => true,
            'api_key' => true,
            'apikey' => true,
            'accesshash' => true,
            'secret' => true,
            'authorization' => true,
        ];

        $masked = [];
        foreach ($data as $key => $val) {
            $lowerKey = strtolower((string)$key);
            if (isset($sensitiveKeys[$lowerKey]) || strpos($lowerKey, 'password') !== false || strpos($lowerKey, 'secret') !== false) {
                if (is_string($val) && strlen($val) > 0) {
                    if (strlen($val) >= 4) {
                        $collectedSecrets[] = $val;
                    }
                    $masked[$key] = '********';
                } else {
                    $masked[$key] = '********';
                }
            } elseif (is_array($val)) {
                $masked[$key] = $this->maskSensitiveData($val, $collectedSecrets);
            } else {
                $masked[$key] = $val;
            }
        }

        return $masked;
    }
}
