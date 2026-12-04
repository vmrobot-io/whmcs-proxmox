<?php
/**
 * VMRobot Provisioning Module for WHMCS
 *
 * VMRobot 1.1.0 | WHMCS native provisioning contract | PHP 8.1+
 * Official VMRobot API v1 Integration (Panel 1.6.25-beta compatible)
 *
 * @package    WHMCS
 * @author     VMRobot
 * @copyright  Copyright (c) VMRobot
 * @link       https://vmrobot.io
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly.');
}

require_once __DIR__ . '/lib/Api.php';
require_once __DIR__ . '/lib/Helpers.php';

if (file_exists(__DIR__ . '/hooks.php')) {
    require_once __DIR__ . '/hooks.php';
}

use VMRobot\Api;
use VMRobot\Helpers;
use WHMCS\Database\Capsule;

// =============================================================================
// 1. MODULE METADATA
// =============================================================================

function vmrobot_MetaData()
{
    return [
        'DisplayName'              => 'VMRobot 1.1.0',
        'APIVersion'               => '1.1',
        'RequiresServer'           => true,
        'DefaultNonSSLPort'        => '443',
        'DefaultSSLPort'           => '443',
        'ServiceSingleSignOnLabel' => false,
        'AdminSingleSignOnLabel'   => false,
        'ListClientsWithStatus'    => false,
    ];
}

// =============================================================================
// 2. CONFIGURATION OPTIONS
// =============================================================================

function vmrobot_ConfigOptions(array $params = [])
{
    $params = Helpers::hydrateParamsFromDb($params);

    $connectionOptions = ['' => '--- Proxmox Bağlantısı Seçin ---'];
    $templateOptions   = ['' => '--- OS Şablonu Seçin ---'];
    $poolOptions       = ['' => 'Otomatik Seç (Tavsiye Edilen)'];
    $planOptions       = ['' => 'Hazır Plan Kullanma (Özel CPU/RAM/Disk)'];

    try { $creds = Helpers::getCredentials($params); }
    catch (\Throwable $e) { $creds = ['key'=>'', 'url'=>'']; }

    if (!empty($creds['key']) && !empty($creds['url'])) {
        $api = new Api($creds['key'], $creds['url']);

        // 1. Bağlantıları Çek (5 dk TTL Cache)
        $connRes = $api->getConnections(true);
        if ($connRes['success'] && is_array($connRes['data'])) {
            foreach (($connRes['data']['entries'] ?? $connRes['data']) as $c) {
                if (!empty($c['id'])) {
                    $cName = $c['name'] ?? 'Proxmox';
                    $cEp   = !empty($c['endpoint']) ? ' (' . parse_url($c['endpoint'], PHP_URL_HOST) . ')' : '';
                    $connectionOptions[$c['id']] = $cName . $cEp;
                }
            }
        }

        // 2. Şablonları Çek (5 dk TTL Cache)
        $activeConnId = $params['configoption1'] ?? '';
        if (!empty($activeConnId)) {
            $tplRes = $api->getTemplates($activeConnId, true);
            if ($tplRes['success'] && is_array($tplRes['data'])) {
                foreach (($tplRes['data']['entries'] ?? $tplRes['data']) as $t) {
                    if (!empty($t['id'])) {
                        $tName = $t['name'] ?? 'Template';
                        $tVmid = !empty($t['vmid']) ? ' [VMID: ' . $t['vmid'] . ']' : '';
                        $templateOptions[$t['id']] = $tName . $tVmid;
                    }
                }
            }
        }

        // 3. Havuzları Çek (5 dk TTL Cache)
        $poolRes = $api->getPools(true);
        if ($poolRes['success']) {
            $poolsList = $poolRes['data']['pools'] ?? $poolRes['data']['entries'] ?? $poolRes['data'] ?? [];
            if (is_array($poolsList)) {
                foreach ($poolsList as $p) {
                    if (!empty($p['id'])) {
                        $pName = $p['name'] ?? 'Pool';
                        $poolOptions[$p['id']] = $pName;
                    }
                }
            }
        }

        // 4. Hazır Planları Çek (Panel 1.6.25+ — eski panellerde 404 sessizce yoksayılır)
        $planRes = $api->getPlans(true);
        if (!empty($planRes['success']) && is_array($planRes['data'] ?? null)) {
            $plansList = $planRes['data']['plans'] ?? $planRes['data']['entries'] ?? $planRes['data']['data'] ?? $planRes['data'];
            if (is_array($plansList)) {
                foreach ($plansList as $pl) {
                    if (is_array($pl) && vmrobot_IsUuid($pl['id'] ?? '')) {
                        $plName = trim((string)($pl['name'] ?? 'Plan'));
                        $specParts = [];
                        if (!empty($pl['cores'])) $specParts[] = (int)$pl['cores'] . ' vCPU';
                        if (!empty($pl['memory_mb'])) $specParts[] = (int)$pl['memory_mb'] . ' MB';
                        if (!empty($pl['disk_gb'])) $specParts[] = (int)$pl['disk_gb'] . ' GB';
                        $planOptions[strtolower($pl['id'])] = $plName . ($specParts ? ' (' . implode(' / ', $specParts) . ')' : '');
                    }
                }
            }
        }
    }

    $connType = count($connectionOptions) > 1 ? 'dropdown' : 'text';
    $tplType  = count($templateOptions) > 1   ? 'dropdown' : 'text';
    $poolType = count($poolOptions) > 1       ? 'dropdown' : 'text';
    $planType = count($planOptions) > 1       ? 'dropdown' : 'text';

    // Güvenlik Notu: API URL ve API Key artık Module Settings'te SAKLANMIYOR.
    // Bunlar WHMCS Sistem Ayarları → Sunucular (tblservers) üzerinde AES-256
    // şifreli olarak tutulur. Sunucu eklendiğinde modül otomatik algılar.
    $config = [
        'connection_id' => [
            'FriendlyName' => 'Proxmox Bağlantısı',
            'Type'         => $connType,
            'Description'  => $connType === 'dropdown'
                ? 'Sunucunun açılacağı Proxmox Node / Bağlantısı'
                : 'VMRobot panelindeki GET /connections UUID\'si',
        ],
        'template_id' => [
            'FriendlyName' => 'Varsayılan İşletim Sistemi',
            'Type'         => $tplType,
            'Description'  => $tplType === 'dropdown'
                ? 'Müşteri siparişte OS seçmezse kurulacak varsayılan şablon'
                : 'GET /connections/{id}/templates UUID\'si',
        ],
        'cores' => [
            'FriendlyName' => 'CPU (Çekirdek)',
            'Type'         => 'text',
            'Size'         => '10',
            'Default'      => '2',
            'Description'  => 'Örn: 2 (1-64 arası)',
        ],
        'memory_mb' => [
            'FriendlyName' => 'RAM (MB)',
            'Type'         => 'text',
            'Size'         => '10',
            'Default'      => '2048',
            'Description'  => 'Örn: 2048 (512-262144 arası)',
        ],
        'disk_gb' => [
            'FriendlyName' => 'Disk (GB)',
            'Type'         => 'text',
            'Size'         => '10',
            'Default'      => '50',
            'Description'  => 'Örn: 50 (4-2048 arası)',
        ],
        'resource_pool_id' => [
            'FriendlyName' => 'Kaynak Havuzu (Opsiyonel)',
            'Type'         => $poolType,
            'Description'  => 'Belirli bir Proxmox kaynak havuzu seçin (veya boş bırakın)',
        ],
    ];

    $config['backup_target_id'] = ['FriendlyName' => 'Yedekleme Hedef UUID', 'Type' => 'text', 'Description' => 'Yalnız bu ürünün yedekleme hedefi; boşsa müşteri yedek oluşturamaz.'];
    $config['plan_id'] = [
        'FriendlyName' => 'Hazır Plan (Opsiyonel)',
        'Type'         => $planType,
        'Description'  => 'Panel 1.6.25+ hazır plan UUID (sunucu tarafı ürün politikası; müşteri tarafından değiştirilemez).',
    ];

    if ($connType === 'dropdown') $config['connection_id']['Options']    = $connectionOptions;
    if ($tplType === 'dropdown')  $config['template_id']['Options']      = $templateOptions;
    if ($poolType === 'dropdown') $config['resource_pool_id']['Options'] = $poolOptions;
    if ($planType === 'dropdown') $config['plan_id']['Options']          = $planOptions;

    return $config;
}

// =============================================================================
// 3. TEST CONNECTION
// =============================================================================

function vmrobot_TestConnection(array $params)
{
    try {
        $params = Helpers::hydrateParamsFromDb($params);
        $api    = Helpers::makeApi($params);
        $res    = $api->me();

        if ($res['success']) {
            $user  = $res['data'] ?? [];
            $name  = $user['name'] ?? $user['email'] ?? 'VMRobot';
            $email = !empty($user['email']) ? ' (' . $user['email'] . ')' : '';

            return [
                'success' => true,
                'error'   => 'Bağlantı Başarılı! VMRobot Hesabı: ' . $name . $email,
            ];
        }

        // Eğer /auth/me yetkisi yoksa /license veya /connections ile bağlantıyı test et
        $licRes = $api->getLicense();
        if ($licRes['success']) {
            return [
                'success' => true,
                'error'   => 'Bağlantı Başarılı! VMRobot API bağlantısı aktif.',
            ];
        }

        $connRes = $api->getConnections(false);
        if ($connRes['success']) {
            return [
                'success' => true,
                'error'   => 'Bağlantı Başarılı! Proxmox Bağlantıları aktif.',
            ];
        }

        $errMsg = $res['error'] ?? $licRes['error'] ?? $connRes['error'] ?? 'API Bağlantısı kurulamadı.';
        if (stripos($errMsg, 'Unauthenticated') !== false) {
            $errMsg = 'Kimlik Doğrulama Hatası (401 - Unauthenticated): Girilen API Token (Access Hash) geçersiz veya süresi dolmuş. Lütfen customer.vmrobot.io panelinden yeni bir API Token oluşturup Access Hash alanına yapıştırın.';
        }

        return [
            'success' => false,
            'error'   => $errMsg,
        ];
    } catch (\Throwable $e) {
        return [
            'success' => false,
            'error'   => 'Bağlantı Hatası: ' . $e->getMessage(),
        ];
    }
}

// =============================================================================
// 4. CREATE ACCOUNT (DUPLICATE KORUMALI PROVISIONING)
// =============================================================================

function vmrobot_CreateAccount(array $params)
{
    $serviceId = (int)($params['serviceid'] ?? 0);
    $locked = false;
    try {
        if ($serviceId <= 0) throw new \RuntimeException('Geçerli hizmet ID gerekli.');
        $params = Helpers::hydrateParamsFromDb($params);
        $locked = Helpers::acquireProvisioningLock($serviceId);
        if (!$locked) return 'Kurulum başka bir işlem tarafından takip ediliyor; tekrar deneyin.';
        $api = Helpers::makeApi($params);
        $intent = Helpers::getProvisioningIntent($serviceId);
        $scope = Helpers::credentialScope($params);
        if (!empty($intent['scope']) && !hash_equals($intent['scope'], $scope)) {
            throw new \RuntimeException('Hizmetin API bağlantısı değişmiş; kayıtlı kurulumu önce doğrulayın.');
        }
        $machineId = Helpers::getServiceMachineId($params);
        if ($machineId) {
            $check = $api->getMachine($machineId, false);
            if (empty($check['success']) || strtolower((string)($check['data']['id'] ?? '')) !== strtolower($machineId)) {
                throw new \RuntimeException('Kayıtlı makine doğrulanamadı; eşleştirme korunuyor, yeni makine oluşturulmadı.');
            }
            return 'success';
        }
        if (!empty($intent['state']) && !in_array($intent['state'],['prepared','rejected'],true)) {
            if ($intent['state'] === 'terminated') throw new \RuntimeException('Sonlandırılmış hizmet otomatik yeniden oluşturulamaz.');
            $found = Helpers::findExistingMachine($params, $serviceId, $intent['name'] ?? '', 1);
            if (!empty($found['id'])) {
                Helpers::saveServiceMachineId($serviceId, $found['id']);
                $recoveredPatch = ['state' => 'accepted', 'machine_id' => $found['id']];
                $foundConn = trim((string)($found['connection_id'] ?? $found['connectionId'] ?? ''));
                if (vmrobot_IsUuid($foundConn)) {
                    $recoveredPatch['actual_connection_id'] = strtolower($foundConn);
                }
                Helpers::saveProvisioningIntent($serviceId, $recoveredPatch);
                Helpers::logServiceActivity($serviceId, $found['id'], 'provision_recovered', 'Kayıtlı kurulum eşleştirmesi doğrulandı.');
                return 'success';
            }
            if (!empty($intent['api_accepted'])) return 'success';
            throw new \RuntimeException('Gönderilen kurulum isteği henüz doğrulanamadı; ikinci bir istek gönderilmedi. Kayıt ve parola korunmuştur.');
        }
        $cfg = Helpers::resolveParams($params);
        $connErr = $tplErr = null;
        $connectionId = Helpers::resolveConnectionUuid($params, $cfg['connection_id'], $connErr);
        $selectedTemplate=null;
        $templateId = Helpers::resolveTemplateUuid($params, $connectionId, $cfg['template_id'], $tplErr, $selectedTemplate);
        if ($connErr || $tplErr || !vmrobot_IsUuid($connectionId) || !vmrobot_IsUuid($templateId)) {
            throw new \RuntimeException($connErr ?: ($tplErr ?: 'Ürünün bağlantı ve işletim sistemi UUID alanlarını doğrulayın.'));
        }
        $resources = vmrobot_ResourcePayload($cfg);
        $password = (string)($params['password'] ?? '');
        if (strlen($password)<12 || strlen($password)>64 || preg_match('/[\s:]/',$password)
            || !preg_match('/[A-Z]/',$password) || !preg_match('/[a-z]/',$password)
            || !preg_match('/[0-9]/',$password) || !preg_match('/[!@#$%^&*_+=\-]/',$password)) $password = Helpers::generatePassword();
        if (!function_exists('encrypt')) throw new \RuntimeException('WHMCS parola şifreleme işlevi gerekli.');
        // Store the exact VM password before dispatch; never substitute a later retry's password.
        Capsule::table('tblhosting')->where('id', $serviceId)->update(['password' => encrypt($password)]);
        $userHostname = trim((string)(
            $params['domain']
            ?? ($params['customfields']['Hostname'] ?? '')
            ?? ($params['customfields']['Server Hostname'] ?? '')
            ?? ''
        ));
        $windows=strtolower((string)($selectedTemplate['os_family']??$selectedTemplate['osFamily']??''))==='windows'
            || stripos((string)($selectedTemplate['name']??''),'windows')!==false;
        $alphabet='abcdefghijklmnopqrstuvwxyz234567';$nameToken='';
        foreach (str_split(random_bytes(13)) as $byte) $nameToken.=$alphabet[ord($byte)&31];
        $suffix='-'.$nameToken;
        $cleanHost=strtolower(trim((string)preg_replace('/[^a-zA-Z0-9\-]/','-', $userHostname),'-'));
        if ($cleanHost==='') $cleanHost='vps';
        $vmName=rtrim(substr($cleanHost,0,($windows?15:63)-strlen($suffix)),'-').$suffix;
        $payload = array_merge($resources, [
            'connection_id' => $connectionId, 'template_id' => $templateId,
            'name' => $vmName, 'ci_password' => $password,
        ]);
        if (!empty($cfg['resource_pool_id'])) {
            if (!vmrobot_IsUuid($cfg['resource_pool_id'])) throw new \RuntimeException('Kaynak havuzu UUID geçersiz.');
            $payload['resource_pool_id'] = strtolower($cfg['resource_pool_id']);
        }
        if (!empty($cfg['plan_id'])) {
            if (!vmrobot_IsUuid($cfg['plan_id'])) throw new \RuntimeException('Hazır plan UUID geçersiz.');
            $payload['plan_id'] = strtolower($cfg['plan_id']);
        }
        Helpers::saveProvisioningIntent($serviceId, [
            'state' => 'submitted', 'name' => $vmName, 'name_token' => $nameToken, 'scope' => $scope,
            'user' => $windows ? 'Administrator' : 'root', 'is_windows' => $windows,
            'server_id' => (int)($params['serverid'] ?? 0), 'connection_id' => strtolower($connectionId),
            'resource_pool_id' => !empty($cfg['resource_pool_id']) ? strtolower($cfg['resource_pool_id']) : '',
            'plan_id' => !empty($cfg['plan_id']) ? strtolower($cfg['plan_id']) : '',
            'request_ref' => bin2hex(random_bytes(16)), 'template_id' => strtolower($templateId),
        ]);
        Helpers::logServiceActivity($serviceId, '', 'provision_submitted', 'WHMCS kurulum isteği API’ye gönderiliyor.');
        $res = $api->createMachine($payload);
        $machineId = $res['data']['id'] ?? '';
        if (empty($res['success'])) {
            // Yalnız sunucu tarafında VM/iş oluşturmadan kesin reddedilen ön kontrol hatalarında
            // düzeltme sonrası yeniden denemeye izin verilir. Zaman aşımı, 5xx veya belirsiz yanıtlarda
            // çift kurulumu önlemek için intent submitted/uncertain durumunda kilitli kalır.
            $rejectedCode = Helpers::isDeterministicProvisionRejection($res);
            if ($rejectedCode !== null) {
                Helpers::saveProvisioningIntent($serviceId, ['state' => 'rejected', 'error_code' => $rejectedCode]);
            }
            $errCode = Helpers::extractErrorCode($res);
            $errDetail = $errCode !== ''
                ? Helpers::translateError($errCode)
                : trim((string)($res['error'] ?? $res['message'] ?? ($res['data']['message'] ?? '')));
            $errSuffix = $errDetail !== '' ? ": {$errDetail}" : '';
            throw new \RuntimeException("VMRobot kurulum isteği başarısız{$errSuffix} (HTTP " . (int)($res['httpCode'] ?? 0) . ").");
        }
        // Some panel APIs acknowledge creation with HTTP 201 and {ok:true}, without a UUID.
        // The accepted request is followed by its persisted random name; it is never replayed.
        Helpers::saveProvisioningIntent($serviceId,['api_accepted'=>true]);
        Helpers::saveServiceTemplate($serviceId,$templateId);
        $actualConn = trim((string)($res['data']['connection_id'] ?? $res['data']['connectionId'] ?? ''));
        if (!vmrobot_IsUuid($machineId)) {
            try {
                $found=Helpers::findExistingMachine($params,$serviceId,$vmName,1);
                $machineId=$found['id']??'';
                if ($actualConn === '' && !empty($found)) {
                    $actualConn = trim((string)($found['connection_id'] ?? $found['connectionId'] ?? ''));
                }
            } catch (\Throwable $e) { $machineId=''; }
            if (!vmrobot_IsUuid($machineId)) {
                Helpers::logServiceActivity($serviceId,'','provision_accepted_waiting_uuid','API kurulumu kabul etti; makine kimliği cron tarafından takip ediliyor.');
                return 'success';
            }
        }
        Helpers::saveServiceMachineId($serviceId, $machineId);
        Helpers::saveServiceTemplate($serviceId, $templateId);
        $acceptedPatch = ['state' => 'accepted', 'machine_id' => $machineId];
        if (vmrobot_IsUuid($actualConn)) {
            $acceptedPatch['actual_connection_id'] = strtolower($actualConn);
        }
        Helpers::saveProvisioningIntent($serviceId, $acceptedPatch);
        Helpers::logServiceActivity($serviceId, $machineId, 'provision_accepted', 'Kurulum API tarafından kabul edildi; erişim hazırlığı takip ediliyor.');
        // WHMCS requires "success" or an error. VM readiness is independently displayed.
        return 'success';
    } catch (\Throwable $e) {
        Helpers::logServiceActivity($serviceId, '', 'provision_failed', 'Kurulum tamamlanamadı; yönetici kontrolü gerekli.', 'failed');
        return 'CreateAccount: ' . $e->getMessage();
    } finally {
        if ($locked) Helpers::releaseProvisioningLock($serviceId);
    }
}

function vmrobot_IsUuid($value)
{
    return is_string($value) && preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/iD', $value) === 1;
}

function vmrobot_ResourcePayload(array $cfg)
{
    $payload = [];
    foreach (['cores' => [1,64], 'memory_mb' => [512,262144], 'disk_gb' => [4,2048]] as $key => $range) {
        $value = $cfg[$key] ?? null;
        if (!is_numeric($value) || (float)$value != (int)$value || (int)$value < $range[0] || (int)$value > $range[1]) {
            throw new \RuntimeException('Ürün kaynak değeri geçersiz: ' . $key);
        }
        $payload[$key] = (int)$value;
    }
    return $payload;
}

function vmrobot_TerminateAccount(array $params)
{
    $serviceId = (int)($params['serviceid'] ?? 0);
    $locked = false;
    try {
        $params = Helpers::hydrateParamsFromDb($params);
        $locked = Helpers::acquireProvisioningLock($serviceId);
        if (!$locked) throw new \RuntimeException('Hizmet üzerinde başka bir işlem var.');
        $id = Helpers::getServiceMachineId($params);
        $intent = Helpers::getProvisioningIntent($serviceId);
        if (!$id) {
            if (($intent['state'] ?? '') === 'terminated') return 'success';
            throw new \RuntimeException('Makine eşleştirmesi yok; silinecek makine tahmin edilmeyecek.');
        }
        if (!empty($intent['scope']) && !hash_equals($intent['scope'], Helpers::credentialScope($params))) {
            throw new \RuntimeException('Kurulumun API bağlantısı değişmiş.');
        }
        $api = Helpers::makeApi($params);
        $check = $api->getMachine($id, false);
        if (empty($check['success']) && (int)($check['httpCode'] ?? 0) !== 404) throw new \RuntimeException('Makine doğrulanamadı; kayıt korunuyor.');
        if (!empty($check['success'])) {
            if (strtolower((string)($check['data']['id'] ?? '')) !== strtolower($id)) throw new \RuntimeException('Makine UUID uyuşmuyor.');
            if (!empty($intent['name']) && ($check['data']['name'] ?? '') !== $intent['name']) throw new \RuntimeException('Makine adı kurulum kaydıyla uyuşmuyor.');
            $res = $api->deleteMachine($id);
            if (empty($res['success']) && (int)($res['httpCode'] ?? 0) !== 404) throw new \RuntimeException('API silme işlemi başarısız; kayıt korunuyor.');
        }
        Helpers::saveProvisioningIntent($serviceId, ['state' => 'terminated', 'machine_id' => $id]);
        Helpers::clearServiceMachineId($serviceId);
        Helpers::logServiceActivity($serviceId, $id, 'machine.deleted', 'Hizmet sonlandırma işlemi doğrulandı.');
        return 'success';
    } catch (\Throwable $e) {
        return 'TerminateAccount: ' . $e->getMessage();
    } finally {
        if ($locked) Helpers::releaseProvisioningLock($serviceId);
    }
}


// =============================================================================
// 6. SUSPEND ACCOUNT (STOP VM)
// =============================================================================

function vmrobot_SuspendAccount(array $params)
{
    return vmrobot_PowerAction($params, 'stop');
}

// =============================================================================
// 7. UNSUSPEND ACCOUNT (START VM)
// =============================================================================

function vmrobot_UnsuspendAccount(array $params)
{
    return vmrobot_PowerAction($params, 'start');
}

// =============================================================================
// 8. CHANGE PASSWORD
// =============================================================================

function vmrobot_ChangePassword(array $params)
{
    try {
        $params    = Helpers::hydrateParamsFromDb($params);
        $serviceId = (int) ($params['serviceid'] ?? 0);
        $machineId = Helpers::getServiceMachineId($params);
        $password  = (string) ($params['password'] ?? '');

        if (!$machineId) {
            return 'Hata: Makine ID bulunamadı.';
        }

        if (strlen($password) < 8 || strlen($password) > 64) {
            return 'Hata: Parola 8 ile 64 karakter arasında olmalıdır.';
        }

        $api = Helpers::makeApi($params);
        $res = $api->changePassword($machineId, $password);

        if (!$res['success']) {
            return 'VMRobot Parola Değiştirilemedi: ' . $res['error'];
        }

        if (class_exists('\WHMCS\Database\Capsule')) {
            try {
                Capsule::table('tblhosting')
                    ->where('id', $serviceId)
                    ->update(['password' => encrypt($password)]);
            } catch (\Throwable $t) {
                return 'API parolayı değiştirdi fakat WHMCS parola kaydı güncellenemedi; yönetici eşitlemesi gerekli.';
            }
        }

        Helpers::logServiceActivity($serviceId, $machineId, 'change_password', 'Parola değişikliği API ve WHMCS kaydında tamamlandı.');
        return 'success';
    } catch (\Throwable $e) {
        return 'ChangePassword Hatası: ' . $e->getMessage();
    }
}

// =============================================================================
// 9. CHANGE PACKAGE (UPGRADE / DOWNGRADE SPECS)
// =============================================================================

function vmrobot_ChangePackage(array $params)
{
    try {
        $params    = Helpers::hydrateParamsFromDb($params);
        $machineId = Helpers::getServiceMachineId($params);
        $cfg       = Helpers::resolveParams($params);

        if (!$machineId) {
            return 'Hata: Makine ID bulunamadı.';
        }

        $payload = vmrobot_ResourcePayload($cfg);

        $api = Helpers::makeApi($params);
        $res = $api->updateResources($machineId, $payload);
        Helpers::logServiceActivity((int)($params['serviceid'] ?? 0), $machineId, 'change_package', 'Ürün kaynak güncelleme isteği gönderildi.', !empty($res['success']) ? 'success' : 'failed');

        if (!$res['success']) {
            return 'VMRobot Kaynak Güncellenemedi: ' . $res['error'];
        }

        return 'success';
    } catch (\Throwable $e) {
        return 'ChangePackage Hatası: ' . $e->getMessage();
    }
}

// =============================================================================
// 10. ADMIN CUSTOM BUTTONS & ACTIONS
// =============================================================================

function vmrobot_AdminCustomButtonArray()
{
    return [
        'Sunucuyu Başlat'   => 'AdminStart',
        'Sunucuyu Durdur'   => 'AdminStop',
        'Yeniden Başlat'    => 'AdminReboot',
        'Yeniden Kur (OS)'  => 'AdminReinstall',
        'IP & Durum Yenile' => 'AdminSync',
    ];
}

function vmrobot_AdminStart(array $params)    { return vmrobot_PowerAction($params, 'start'); }
function vmrobot_AdminStop(array $params)     { return vmrobot_PowerAction($params, 'stop'); }
function vmrobot_AdminReboot(array $params)   { return vmrobot_PowerAction($params, 'reboot'); }

function vmrobot_AdminReinstall(array $params)
{
    try {
        $params    = Helpers::hydrateParamsFromDb($params);
        $machineId = Helpers::getServiceMachineId($params);
        $cfg       = Helpers::resolveParams($params);

        if (!$machineId) {
            return 'Makine ID bulunamadı.';
        }

        $intent = Helpers::getProvisioningIntent((int)($params['serviceid'] ?? 0));
        $preferredConn = (!empty($intent['actual_connection_id']) && vmrobot_IsUuid($intent['actual_connection_id']))
            ? (string)$intent['actual_connection_id']
            : ($cfg['connection_id'] ?? '');
        $connId = Helpers::resolveConnectionUuid($params, $preferredConn);
        $tplError=null;$selectedTemplate=null;
        $tplId  = Helpers::resolveTemplateUuid($params, $connId, $cfg['template_id'],$tplError,$selectedTemplate);

        $api = Helpers::makeApi($params);
        if (!vmrobot_IsUuid($connId) || !vmrobot_IsUuid($tplId)) return 'Bağlantı / işletim sistemi doğrulanamadı.';
        $res = $api->reinstall($machineId, $tplId);

        $chosenTplName = '';
        if (!empty($connId) && !empty($tplId)) {
            $tplRes = $api->getTemplates($connId, true);
            if ($tplRes['success'] && is_array($tplRes['data'])) {
                foreach (($tplRes['data']['entries'] ?? $tplRes['data']) as $t) {
                    if (($t['id'] ?? '') === $tplId) {
                        $chosenTplName = $t['name'] ?? '';
                        break;
                    }
                }
            }
        }

        $serviceId = (int) ($params['serviceid'] ?? 0);
        Helpers::logServiceActivity($serviceId, $machineId, 'reinstall', 'Admin tarafından işletim sistemi yeniden kurulumu başlatıldı' . (!empty($chosenTplName) ? ' (' . $chosenTplName . ')' : '') . '.', $res['success'] ? 'success' : 'failed');

        if (!$res['success']) {
            return 'Yeniden Kurulum Başlatılamadı: ' . $res['error'];
        }

        if ($serviceId && !empty($tplId)) {
            $windows=strtolower((string)($selectedTemplate['os_family']??$selectedTemplate['osFamily']??''))==='windows'||stripos((string)($selectedTemplate['name']??''),'windows')!==false;
            Helpers::saveProvisioningIntent($serviceId,['user'=>$windows?'Administrator':'root','is_windows'=>$windows]);
            Helpers::saveServiceTemplate($serviceId, $tplId, $chosenTplName);
        }

        return 'success';
    } catch (\Throwable $e) {
        return 'Hata: ' . $e->getMessage();
    }
}

function vmrobot_AdminSync(array $params)
{
    try {
        $params    = Helpers::hydrateParamsFromDb($params);
        $serviceId = (int) ($params['serviceid'] ?? 0);
        $machineId = Helpers::getServiceMachineId($params);

        if (!$machineId) {
            return 'Makine ID bulunamadı.';
        }

        Helpers::pollAndSaveMachineIp($params, $serviceId, $machineId, 1);
        return 'success';
    } catch (\Throwable $e) {
        return 'Hata: ' . $e->getMessage();
    }
}

// =============================================================================
// 11. ADMIN SERVICES TAB FIELDS
// =============================================================================

function vmrobot_AdminServicesTabFields(array $params)
{
    try {
        $params    = Helpers::hydrateParamsFromDb($params);
        $machineId = Helpers::getServiceMachineId($params);

        if (!$machineId) {
            return [
                'VMRobot Durumu' => '<span style="color:#d9534f;font-weight:bold;">Makine Henüz Oluşturulmamış</span>',
            ];
        }

        $res = Helpers::getMachineDetailsWithAccessReady($params, $machineId);

        if (!$res['success']) {
            if ((int)($res['httpCode'] ?? 0) === 404) {
                return [
                    'Makine UUID'    => htmlspecialchars((string)$machineId),
                    'VMRobot Durumu' => '<span style="color:#d9534f;font-weight:bold;">Makine panelde bulunamadı (404). Güvenlik nedeniyle mevcut hizmet eşleştirmesi otomatik silinmedi veya yeni bir kopyaya bağlanmadı; manuel doğrulama gerekir.</span>',
                    'Modül Sürümü'   => '1.1.0',
                ];
            }
            return [
                'VMRobot Durumu' => '<span style="color:#d9534f;">Hata: ' . htmlspecialchars((string)$res['error']) . '</span>',
                'Modül Sürümü'   => '1.1.0',
            ];
        }

        $m = $res['data'] ?? [];
        $status = strtolower((string)($m['status'] ?? ''));
        $accessReady = Helpers::normalizeBoolField($m['access_ready'] ?? false);
        $osInfo = Helpers::resolveMachineOsDetails($params, $m);
        $access = Helpers::resolveAccessEndpoint($m, [
            'os_name' => $osInfo['name'] ?? '',
            'user'    => Helpers::guestUser($params, $m),
            'ip'      => (string)($m['ip_address'] ?? $m['ipAddress'] ?? ''),
        ]);

        if ($status === 'running' && $accessReady) {
            $statusHtml = '<span class="label label-success" style="background:#5cb85c;padding:3px 8px;color:#fff;border-radius:3px;">● Aktif (' . htmlspecialchars($access['protocol']) . ' Erişim Hazır)</span>';
        } elseif ($status === 'running' && !$accessReady) {
            $statusHtml = '<span class="label label-warning" style="background:#f0ad4e;padding:3px 8px;color:#fff;border-radius:3px;">● Başlatıldı (' . htmlspecialchars($access['protocol']) . '/Cloud-Init Bekleniyor)</span>';
        } elseif ($status === 'stopped' && $accessReady) {
            $statusHtml = '<span class="label label-default" style="background:#777;padding:3px 8px;color:#fff;border-radius:3px;">● Durmuş (Kurulu)</span>';
        } elseif (in_array($status, ['cloning', 'configuring', 'ready', 'busy', 'creating'], true)) {
            $statusHtml = '<span class="label label-info" style="background:#17a2b8;padding:3px 8px;color:#fff;border-radius:3px;">● Kuruluyor (' . htmlspecialchars($status) . ')</span>';
        } elseif ($status === 'failed') {
            $statusHtml = '<span class="label label-danger" style="background:#d9534f;padding:3px 8px;color:#fff;border-radius:3px;">● Hata (' . htmlspecialchars((string)($m['last_error'] ?? 'failed')) . ')</span>';
        } else {
            $statusHtml = htmlspecialchars(ucfirst($status));
        }

        // Proxmox Cluster, Depolama & Yedekleme Eklentisi Durumu (Yönetici görünümü)
        $cfg = Helpers::resolveParams($params);
        $intent = Helpers::getProvisioningIntent((int)($params['serviceid'] ?? 0));
        $effectiveConn = (!empty($m['connection_id']) && vmrobot_IsUuid($m['connection_id']))
            ? (string)$m['connection_id']
            : ((!empty($intent['actual_connection_id']) && vmrobot_IsUuid($intent['actual_connection_id'])) ? (string)$intent['actual_connection_id'] : ($cfg['connection_id'] ?? ''));
        $connId = Helpers::resolveConnectionUuid($params, $effectiveConn);
        $api = Helpers::makeApi($params);
        $storageInfoStr = '-';
        $bridgeInfoStr  = !empty($m['bridge']) ? (string)$m['bridge'] : '-';

        $backupLicenseHtml = '<span style="color:#777;">Doğrulanamadı</span>';
        try {
            $licSummary = Helpers::extractBackupLicenseSummary($api->getLicense(false));
            if ($licSummary['state'] === 'active') {
                $expLabel = $licSummary['unlimited']
                    ? 'Süresiz Hak'
                    : (!empty($licSummary['expires_at']) ? 'Bitiş: ' . htmlspecialchars(Helpers::formatDateTime($licSummary['expires_at'])) : 'Aktif');
                $backupLicenseHtml = '<span style="color:#5cb85c;font-weight:bold;">Aktif (' . $expLabel . ')</span>';
            } elseif ($licSummary['state'] === 'addon_expired') {
                $expNote = !empty($licSummary['expires_at']) ? ' (' . htmlspecialchars(Helpers::formatDateTime($licSummary['expires_at'])) . ')' : '';
                $backupLicenseHtml = '<span style="color:#d9534f;font-weight:bold;">Süresi Doldu' . $expNote . '</span> — <a href="https://vmrobot.io" target="_blank" rel="noopener noreferrer">Eklentiyi Yenile</a>';
            } elseif ($licSummary['state'] === 'addon_missing') {
                $backupLicenseHtml = '<span style="color:#f0ad4e;font-weight:bold;">Eklenti Yok</span> — <a href="https://vmrobot.io" target="_blank" rel="noopener noreferrer">Eklenti Satın Al</a>';
            }
        } catch (\Throwable $_) {}

        if (!empty($connId)) {
            try {
                $stRes = $api->getStorages($connId);
                if (!empty($stRes['success']) && !empty($stRes['data'])) {
                    $stEntries = $stRes['data']['entries'] ?? (is_array($stRes['data']) ? $stRes['data'] : []);
                    $stNames = [];
                    foreach ($stEntries as $st) {
                        if (is_array($st)) {
                            $name = $st['name'] ?? $st['storage'] ?? '';
                            $type = $st['type'] ?? '';
                            if (!empty($name)) {
                                $stNames[] = $name . ($type ? " [{$type}]" : '');
                            }
                        }
                    }
                    if (!empty($stNames)) {
                        $storageInfoStr = implode(', ', array_slice($stNames, 0, 4));
                    }
                }

                if ($bridgeInfoStr === '-') {
                    $brRes = $api->getBridges($connId);
                    if (!empty($brRes['success']) && !empty($brRes['data'])) {
                        $brEntries = $brRes['data']['entries'] ?? (is_array($brRes['data']) ? $brRes['data'] : []);
                        $brNames = [];
                        foreach ($brEntries as $br) {
                            if (is_array($br)) {
                                $name = $br['name'] ?? $br['iface'] ?? '';
                                if (!empty($name)) {
                                    $brNames[] = $name;
                                }
                            }
                        }
                        if (!empty($brNames)) {
                            $bridgeInfoStr = implode(', ', array_slice($brNames, 0, 4));
                        }
                    }
                }
            } catch (\Throwable $_) {}
        }

        $portBadge = htmlspecialchars($access['protocol'] . ' :' . $access['port'])
            . ($access['is_custom_port'] ? ' <span class="label label-info" style="background:#3b82f6;color:#fff;padding:2px 6px;border-radius:3px;">Özel Port</span>' : '');
        $poolDisplay = (string)($m['resource_pool_id'] ?? $intent['resource_pool_id'] ?? $cfg['resource_pool_id'] ?? '');

        return [
            'Makine UUID'       => htmlspecialchars((string)$machineId),
            'Proxmox VMID'      => htmlspecialchars((string)($m['vmid'] ?? '-')),
            'Node / Düğüm'      => htmlspecialchars((string)($m['node'] ?? '-')),
            'Durum'             => $statusHtml,
            'Bağlantı / Port'   => $portBadge,
            'Erişim Durumu'     => $accessReady ? '<span style="color:#5cb85c;font-weight:bold;">Hazır (true)</span>' : '<span style="color:#f0ad4e;font-weight:bold;">Bekleniyor (false)</span>',
            'IP Adresi'         => '<strong>' . htmlspecialchars((string)($m['ip_address'] ?? 'Atanmadı')) . '</strong>',
            'Gateway'           => htmlspecialchars((string)($m['gateway'] ?? '-')),
            'Kaynak Havuzu'     => $poolDisplay !== '' ? htmlspecialchars($poolDisplay) : '-',
            'Yedekleme Eklentisi' => $backupLicenseHtml,
            'Proxmox Depo'      => htmlspecialchars($storageInfoStr),
            'Ağ Arayüzü'        => htmlspecialchars($bridgeInfoStr),
            'Kullanıcı'         => htmlspecialchars($access['user']),
            'Kaynaklar'         => htmlspecialchars((string)($m['cores'] ?? '-')) . ' Çekirdek / ' .
                                   htmlspecialchars((string)($m['memory_mb'] ?? '-')) . ' MB RAM / ' .
                                   htmlspecialchars((string)($m['disk_gb'] ?? '-')) . ' GB Disk',
            'Oluşturulma'       => htmlspecialchars((string)($m['created_at'] ?? '-')),
            'Son Hata'          => htmlspecialchars((string)($m['last_error'] ?? 'Yok')),
            'Modül Sürümü'      => '1.1.0',
        ];
    } catch (\Throwable $e) {
        return ['Hata' => htmlspecialchars($e->getMessage())];
    }
}

function vmrobot_AdminServicesTabFieldsSave(array $params)
{
    return 'success';
}

function vmrobot_UsageUpdate(array $params)
{
    try {
        $serverId = (int)($params['serverid'] ?? 0);
        if ($serverId <= 0) return 'Kullanım eşitlemesi için açık sunucu ID gerekli.';
        $api = Helpers::makeApi($params);
        $services = Capsule::table('tblhosting')->join('tblproducts','tblproducts.id','=','tblhosting.packageid')
            ->where('tblproducts.servertype','vmrobot')->where('tblhosting.server',$serverId)
            ->whereIn('tblhosting.domainstatus',['Active','Suspended'])
            ->select('tblhosting.id','tblhosting.username')->get();
        $wanted = [];
        foreach ($services as $service) if (vmrobot_IsUuid($service->username)) $wanted[strtolower($service->username)][] = (int)$service->id;
        if (!$wanted) return 'success';
        $found = [];
        for ($page=1; $page<=100; $page++) {
            $res = $api->getMachines($page,100,false);
            $entries = vmrobot_Entries($res,'machines');
            foreach ($entries as $machine) {
                $id = strtolower((string)($machine['id'] ?? ''));
                if (isset($wanted[$id])) $found[$id] = $machine;
            }
            $last = (int)($res['data']['last_page'] ?? $res['data']['pagination']['last_page'] ?? 0);
            if (count($found) === count($wanted) || ($last>0 && $page >= $last) || ($last===0 && count($entries)<100)) break;
            if ($page===100) return 'API makine listesi tamamlanamadı; kullanım kaydı değiştirilmedi.';
        }
        foreach ($found as $id=>$machine) {
            $update = [];
            foreach (['disk_used_mb'=>'diskusage','disk_gb'=>'disklimit','bandwidth_used_mb'=>'bwusage','bandwidth_limit_gb'=>'bwlimit'] as $remote=>$local) {
                if (isset($machine[$remote]) && is_numeric($machine[$remote]) && (float)$machine[$remote]>=0) {
                    $update[$local] = (int)$machine[$remote] * (substr($remote,-3)==='_gb' ? 1024 : 1);
                }
            }
            if (!$update) continue;
            $update['lastupdate'] = date('Y-m-d H:i:s');
            Capsule::table('tblhosting')->where('server',$serverId)->whereIn('id',$wanted[$id])->update($update);
        }
        return 'success';
    } catch (\Throwable $e) {
        return 'UsageUpdate: ' . $e->getMessage();
    }
}


/**
 * WHMCS ve Smarty ortamında güvenli HTTP / JavaScript yönlendirmesi yapar.
 * Headers_sent durumunda bile sayfanın beyaz kalmasını önler.
 *
 * @param  string $url
 * @return void
 */
function vmrobot_SafeRedirect($url)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }
    echo '<!DOCTYPE html><html><head><meta charset="utf-8">';
    echo '<meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">';
    echo '<script>window.location.replace(' . json_encode($url) . ');</script>';
    echo '</head><body>';
    echo '<p>Yönlendiriliyorsunuz... <a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Tıklayın</a></p>';
    echo '</body></html>';
    exit;
}

// =============================================================================
// 12. CLIENT AREA INTERFACE (CONTROLLER & SMARTY VIEW DISPATCHER)
// =============================================================================

/** Resolve the current session's client, never the service owner's injected params. */
function vmrobot_ClientService(array $params)
{
    if (!class_exists('WHMCS\\Database\\Capsule')) throw new \RuntimeException('Hizmet yetkisi doğrulanamadı.');
    $service = Capsule::table('tblhosting')->join('tblproducts', 'tblproducts.id', '=', 'tblhosting.packageid')
        ->where('tblhosting.id', (int)($params['serviceid'] ?? 0))
        ->where('tblproducts.servertype', 'vmrobot')
        ->select('tblhosting.*', 'tblproducts.name as productname')->first();
    $clientId = 0;
    if (class_exists('WHMCS\\Authentication\\CurrentUser')) {
        $current = new \WHMCS\Authentication\CurrentUser;
        $client = $current->client();
        if ($client) $clientId = (int)$client->id;
    } else {
        $clientId = (int)($_SESSION['uid'] ?? 0);
    }
    if (!$service || $clientId <= 0 || (int)$service->userid !== $clientId) {
        throw new \RuntimeException('Bu hizmete erişim yetkiniz yok.');
    }
    // The module includes credentials and control-plane data; account membership alone is insufficient.
    if (!function_exists('checkContactPermission')) throw new \RuntimeException('WHMCS ürün yönetimi izin doğrulayıcısı bulunamadı; erişim engellendi.');
    if (checkContactPermission('manageproducts') === false) throw new \RuntimeException('Ürün yönetimi yetkiniz yok.');
    return $service;
}

function vmrobot_ConsoleOrigins(array $params)
{
    $origins = ['https://api-tr.vmrobot.io', 'https://tr-api2.vmrobot.io', 'https://api-tr-2.vmrobot.io', 'https://api-de.vmrobot.io'];
    return array_values(array_unique($origins));
}

/** Sunucu tarafı konsol doğrulaması: bölgesel kaynaklar + bağlı panelin kendi HTTPS origin'i (Panel 1.0.1+). */
function vmrobot_ConsoleAllowedOrigins(array $params)
{
    $origins = vmrobot_ConsoleOrigins($params);
    try {
        $creds = Helpers::getCredentials($params);
        $parts = parse_url($creds['url']);
        if ($parts && strtolower((string)($parts['scheme'] ?? '')) === 'https' && !empty($parts['host'])) {
            $panelOrigin = 'https://' . strtolower($parts['host'])
                . (isset($parts['port']) && (int)$parts['port'] !== 443 ? ':' . (int)$parts['port'] : '');
            $origins[] = $panelOrigin;
        }
    } catch (\Throwable $ignored) {}
    return array_values(array_unique($origins));
}

function vmrobot_ConsoleUrl($value, array $params, ?string &$verifiedOrigin = null)
{
    $value = (string)$value;
    $url = parse_url($value);
    if (!$url || ($url['scheme'] ?? '') !== 'https' || empty($url['host']) || isset($url['user']) || isset($url['pass']) || isset($url['fragment'])
        || !preg_match('~^/console/[a-f0-9]{8}(?:-[a-f0-9]{4}){3}-[a-f0-9]{12}$~iD', $url['path'] ?? '')
        || !preg_match('/^k=[A-Za-z0-9]{48}$/D', $url['query'] ?? '') || preg_match('/[\x00-\x20\x7f\\\\]/', $value)) throw new \RuntimeException('Konsol adresi doğrulanamadı.');
    $origin = 'https://' . strtolower($url['host']) . (isset($url['port']) && (int)$url['port'] !== 443 ? ':' . (int)$url['port'] : '');
    if (!in_array($origin, vmrobot_ConsoleAllowedOrigins($params), true)) throw new \RuntimeException('Konsol kaynağı izinli değil.');
    $verifiedOrigin = $origin;
    return (string)$value;
}

function vmrobot_Entries(array $response, $key = 'entries')
{
    if (empty($response['success']) || !is_array($response['data'] ?? null)) throw new \RuntimeException('API listesi alınamadı.');
    $data = $response['data'];
    $entries = $data[$key] ?? $data['entries'] ?? $data['data'] ?? $data;
    if (!is_array($entries)) throw new \RuntimeException('API liste biçimi geçersiz.');
    return array_values(array_filter($entries, 'is_array'));
}

/** Public API IP lists are provider-wide: require an explicit current-machine link. */
function vmrobot_MachineAddresses($api, $id, &$unavailableReason = null)
{
    $owned=[];$unavailableReason='';$lang=Helpers::getLangArray();
    $rdns=$api->getRdns(false);
    $disabled=($rdns['data']['error']['code']??'')==='module_disabled';
    if(empty($rdns['success']))$unavailableReason=$disabled
        ?($lang['vmr_rdns_disabled']??'Reverse DNS is disabled on this connection.')
        :($lang['vmr_rdns_unavailable']??'Reverse DNS information is currently unavailable.');
    foreach($rdns['data']['addresses']??[] as $item){
        if(!is_array($item)||strcasecmp((string)($item['machine_id']??$item['machineId']??$item['machine']['id']??''),(string)$id)!==0||!vmrobot_IsUuid($item['id']??''))continue;
        $item['ip']=$item['address']??$item['ip_address']??$item['ip']??'';
        $item['ptr']=$item['hostname']??$item['ptr']??'';$item['manageable']=!empty($rdns['success']);$owned[$item['id']]=$item;
    }
    // Older API versions expose assignment in the pool DTO. Never match by IP/name.
    if(!$owned&&!$disabled){
        for($page=1;$page<=100;$page++){
            $res=$api->getIpAddresses($page,100);if(empty($res['success']))break;$entries=vmrobot_Entries($res);
            foreach($entries as $item){
                if(strcasecmp((string)($item['machine_id']??$item['machineId']??''),(string)$id)!==0||!vmrobot_IsUuid($item['id']??''))continue;
                $item['ip']=$item['ip']??$item['ip_address']??$item['address']??'';
                $item['ptr']=$item['hostname']??$item['ptr']??'';$item['manageable']=!empty($rdns['success']);$owned[$item['id']]=$item;
            }
            $last=(int)($res['data']['last_page']??$res['data']['meta']['last_page']??0);
            if(($last>0&&$page>=$last)||($last===0&&count($entries)<100))break;
        }
        if($page>100)throw new \RuntimeException('IP listesi tamamlanamadı.');
    }
    if(!$owned){
        // A current-machine response proves display ownership, but cannot authorize PTR writes.
        $res=$api->getMachine($id,false);$machine=$res['data']??[];
        $ip=(string)($machine['ip_address']??$machine['ipAddress']??'');
        if(!empty($res['success'])&&strcasecmp((string)($machine['id']??''),(string)$id)===0&&filter_var($ip,FILTER_VALIDATE_IP))
            $owned['primary']=['id'=>'','ip'=>$ip,'type'=>'primary','subnet'=>$machine['subnet']??'','gateway'=>$machine['gateway']??'','ptr'=>'','manageable'=>false];
    }
    foreach($owned as &$item)$item['ptr_unavailable_reason']=$unavailableReason;
    return array_values($owned);
}

function vmrobot_RequireChild($api, $id, $type, $value)
{
    $entries = $type === 'snapshot' ? vmrobot_Entries($api->getSnapshots($id, false), 'snapshots') : Helpers::parseBackupList($api->getMachineBackups($id, false));
    foreach ($entries as $item) {
        if ((string)($item[$type === 'snapshot' ? 'name' : 'id'] ?? '') === (string)$value && $value !== '') {
            if ($type !== 'snapshot' && ($item['status'] ?? '') !== 'completed') throw new \RuntimeException('Yedek henüz tamamlanmadı; bu işlem kullanılamaz.');
            return;
        }
    }
    throw new \RuntimeException('Bu kayıt hizmete ait değil veya liste doğrulanamadı.');
}

function vmrobot_ClientMutation($api, array $params, $id, $action)
{
    switch ($action) {
        case 'power_action':
            $power = (string)($_POST['power_action'] ?? $_POST['action'] ?? '');
            if (!in_array($power, ['start', 'stop', 'shutdown', 'reboot'], true)) throw new \RuntimeException('Geçersiz güç komutu.');
            return $api->powerAction($id, $power);
        case 'start': case 'stop': case 'shutdown': case 'reboot':
            return $api->powerAction($id, $action);
        case 'change_password':
            $password = (string)($_POST['vmr_new_password'] ?? $_POST['new_password'] ?? '');
            if (strlen($password) < 8 || strlen($password) > 64) throw new \RuntimeException('Parola 8–64 karakter olmalı.');
            $res = $api->changePassword($id, $password);
            if (!empty($res['success'])) Capsule::table('tblhosting')->where('id', (int)$params['serviceid'])->update(['password' => encrypt($password)]);
            return $res;
        case 'reinstall':
            $template = (string)($_POST['vmr_template'] ?? $_POST['reinstall_template'] ?? '');
            $cfg = Helpers::resolveParams($params);
            $intent = Helpers::getProvisioningIntent((int)($params['serviceid'] ?? 0));
            $preferredConn = (!empty($intent['actual_connection_id']) && vmrobot_IsUuid($intent['actual_connection_id']))
                ? (string)$intent['actual_connection_id']
                : ($cfg['connection_id'] ?? '');
            $connection = Helpers::resolveConnectionUuid($params, $preferredConn);
            $error = null;
            $selectedTemplate=null;
            $verified = Helpers::resolveTemplateUuid($params, $connection, $template, $error, $selectedTemplate);
            if ($error || empty($verified) || !vmrobot_IsUuid($verified)) throw new \RuntimeException('İşletim sistemi bu bağlantıya ait değil.');
            $eligible = array_column(Helpers::operatingSystemTemplates($api->getTemplates($connection, false), $connection), 'id');
            if (!in_array(strtolower($verified), $eligible, true)) throw new \RuntimeException('Yeniden kurulum için yalnız işletim sistemi seçilebilir.');
            $template = $verified;
            $password = (string)($_POST['vmr_reinstall_password'] ?? $_POST['reinstall_password'] ?? '');
            if ($password !== '' && (strlen($password) < 8 || strlen($password) > 64)) throw new \RuntimeException('Parola 8–64 karakter olmalı.');
            $res = $api->reinstall($id, $template, $password ?: null);
            if (!empty($res['success'])) {
                Helpers::saveServiceTemplate((int)$params['serviceid'], $template);
                $windows=strtolower((string)($selectedTemplate['os_family']??$selectedTemplate['osFamily']??''))==='windows'||stripos((string)($selectedTemplate['name']??''),'windows')!==false;
                Helpers::saveProvisioningIntent((int)$params['serviceid'],['user'=>$windows?'Administrator':'root','is_windows'=>$windows]);
                if ($password !== '') Capsule::table('tblhosting')->where('id', (int)$params['serviceid'])->update(['password' => encrypt($password)]);
            }
            return $res;
        case 'create_snapshot':
            $name = (string)($_POST['vmr_snapshot_name'] ?? '');
            if (!preg_match('/^[A-Za-z][A-Za-z0-9_-]{1,39}$/D', $name)) throw new \RuntimeException('Snapshot adı geçersiz.');
            return $api->createSnapshot($id, ['name' => $name, 'description' => substr((string)($_POST['vmr_snapshot_desc'] ?? ''), 0, 200), 'with_memory' => !empty($_POST['vmr_snapshot_ram'])]);
        case 'rollback_snapshot': case 'delete_snapshot':
            $name = (string)($_POST['vmr_snapshot_name'] ?? '');
            vmrobot_RequireChild($api, $id, 'snapshot', $name);
            return $action === 'delete_snapshot' ? $api->deleteSnapshot($id, $name) : $api->rollbackSnapshot($id, $name);
        case 'create_backup':
            $target = Helpers::resolveParams($params)['backup_target_id'] ?? '';
            if (!vmrobot_IsUuid($target)) throw new \RuntimeException('Üründe yedekleme hedefi yapılandırılmamış.');
            $res = $api->createBackup($id, ['target_id' => strtolower(trim($target))]);
            if (empty($res['success'])) {
                $licRes = in_array((int)($res['httpCode'] ?? 0), [401, 402, 403, 422], true) ? $api->getLicense(false) : null;
                $cls = Helpers::classifyBackupAccess($res, $licRes);
                $res['error'] = $cls['customer_message'];
                $res['backup_status'] = [
                    'state'      => $cls['state'],
                    'can_create' => false,
                    'can_manage' => false,
                    'code'       => $cls['code'],
                    'message'    => $cls['customer_message'],
                ];
            }
            return $res;
        case 'restore_backup': case 'delete_backup':
            $record = (string)($_POST['vmr_backup_id'] ?? '');
            vmrobot_RequireChild($api, $id, 'backup', $record);
            $res = $action === 'delete_backup' ? $api->deleteBackup($id, $record) : $api->restoreBackup($id, $record);
            if (empty($res['success'])) {
                $licRes = in_array((int)($res['httpCode'] ?? 0), [401, 402, 403, 422], true) ? $api->getLicense(false) : null;
                $cls = Helpers::classifyBackupAccess($res, $licRes);
                $res['error'] = $cls['customer_message'];
                $res['backup_status'] = [
                    'state'      => $cls['state'],
                    'can_create' => false,
                    'can_manage' => false,
                    'code'       => $cls['code'],
                    'message'    => $cls['customer_message'],
                ];
            }
            return $res;
        case 'update_rdns': case 'set_rdns':
            $address = (string)($_POST['vmr_rdns_address'] ?? '');
            $hostname = strtolower(trim((string)($_POST['vmr_rdns_ptr'] ?? '')));
            if (strlen($hostname) > 253 || !preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/D', $hostname)) throw new \RuntimeException('Geçerli PTR alan adı gerekli.');
            foreach (vmrobot_MachineAddresses($api, $id) as $item) {
                if ($item['id'] === $address) return $api->updateRdns($address, $hostname);
            }
            throw new \RuntimeException('IP adresi bu makineye ait değil.');
        case 'open_console': case 'get_vnc_console': case 'vnc':
            $res = $api->openConsole($id, Helpers::getClientIp());
            if (!empty($res['success'])) {
                $verifiedOrigin = null;
                $res['url'] = vmrobot_ConsoleUrl($res['data']['url'] ?? '', $params, $verifiedOrigin);
                if ($verifiedOrigin !== null) {
                    $res['origin'] = $verifiedOrigin;
                }
            }
            return $res;
        default:
            throw new \RuntimeException('Bu müşteri işlemi desteklenmiyor.');
    }
}

function vmrobot_ClientArea(array $params)
{
    $ajax = (string)($_POST['vmrobot_ajax'] ?? $_GET['vmrobot_ajax'] ?? '');
    $error = $success = null;
    try {
        // Authorization precedes hydration and every provider request; DB failures deny access.
        $service = vmrobot_ClientService($params);
        $params = Helpers::hydrateParamsFromDb($params);
        $serviceId = (int)$service->id;
        $id = Helpers::getServiceMachineId($params);
        $api = Helpers::makeApi($params);
        $readActions = ['poll_status','get_live_details','get_metrics','get_templates','get_snapshots','get_backups','get_rdns','get_activity_logs','get_ip_addresses'];
        $mutation = (string)($_POST['vmrobot_action'] ?? ($ajax !== '' && !in_array($ajax, $readActions, true) ? $ajax : ''));
        if ($ajax !== '' && !in_array($ajax, $readActions, true) && $mutation === '') throw new \RuntimeException('Geçersiz işlem.');
        if ($mutation !== '') {
            if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !Helpers::validateCsrfToken()) throw new \RuntimeException('POST ve geçerli güvenlik belirteci gerekli.');
            if ($service->domainstatus !== 'Active' || !$id) throw new \RuntimeException('Aktif ve kurulmuş hizmet gerekli.');
            $res = vmrobot_ClientMutation($api, $params, $id, $mutation);
            $eventAction = $mutation === 'power_action' ? 'power_' . (string)($_POST['power_action'] ?? '') : $mutation;
            Helpers::logServiceActivity($serviceId, $id, $eventAction, 'Müşteri hizmet işlemi: ' . $eventAction, !empty($res['success']) ? 'success' : 'failed');
            if ($ajax !== '') vmrobot_Json($res);
            if (empty($res['success'])) $error = $res['error'] ?? 'API işlemi başarısız.';
            else $success = 'İşlem API tarafından kabul edildi.';
        }
        // These lists use the authorized service mapping directly; avoid unrelated provider reads.
        $needsMachineState = in_array($ajax, ['', 'poll_status', 'get_live_details', 'get_rdns'], true);
        $machineResponse = $id && $needsMachineState ? Helpers::getMachineDetailsWithAccessReady($params, $id) : ['success' => false, 'data' => []];
        $m = !empty($machineResponse['success']) && is_array($machineResponse['data'] ?? null) ? $machineResponse['data'] : [];
        $status = strtolower((string)($m['status'] ?? ($id ? 'unknown' : 'pending')));
        $accessReady = Helpers::normalizeBoolField($m['access_ready'] ?? $m['accessReady'] ?? false);
        $ready = $accessReady && in_array($status, ['running','stopped','shutdown'], true) && (int)($m['vmid'] ?? 0) > 0;
        $ip = (string)($m['ip_address'] ?? $m['ipAddress'] ?? $service->dedicatedip ?? '');
        if ($ip && filter_var($ip, FILTER_VALIDATE_IP) && !empty($machineResponse['success'])) Helpers::saveServiceIpAddress($serviceId, $ip);
        $lang = Helpers::getLangArray();
        if ($ajax !== '') {
            $data = ['success' => true];
            switch ($ajax) {
                case 'poll_status':
                    $osPoll = Helpers::resolveMachineOsDetails($params, $m);
                    $accPoll = Helpers::resolveAccessEndpoint($m, ['os_name' => $osPoll['name'] ?? '', 'user' => Helpers::guestUser($params, array_replace($m, ['template_name' => $osPoll['name'] ?? ''])), 'ip' => $ip]);
                    $data = [
                        'success'            => !$id || !empty($machineResponse['success']),
                        'ready'              => $ready,
                        'access_ready'       => $accessReady,
                        'status'             => $status,
                        'step'               => $ready ? 5 : (['pending'=>1,'creating'=>1,'cloning'=>2,'configuring'=>3,'running'=>4][$status] ?? 1),
                        'ip'                 => $ip,
                        'vmid'               => $m['vmid'] ?? null,
                        'machine_id'         => $id,
                        'node'               => $m['node'] ?? '',
                        'access_protocol'    => $accPoll['protocol'],
                        'access_port'        => $accPoll['port'],
                        'is_custom_port'     => $accPoll['is_custom_port'],
                        'connect_hint'       => $accPoll['connect_hint'],
                        'is_windows'         => $accPoll['is_windows'],
                        'ci_user'            => $accPoll['user'],
                        'app_access'         => Helpers::resolveAppAccessInfo($m),
                        'error'              => $id && empty($machineResponse['success']) ? 'API durumu alınamadı.' : ($status === 'failed' ? 'Kurulum başarısız; yönetici kontrolü gerekli.' : null),
                    ];
                    break;
                case 'get_live_details':
                    $osLive = Helpers::resolveMachineOsDetails($params, $m);
                    $accLive = Helpers::resolveAccessEndpoint($m, ['os_name' => $osLive['name'] ?? '', 'user' => Helpers::guestUser($params, array_replace($m, ['template_name' => $osLive['name'] ?? ''])), 'ip' => $ip]);
                    $data = [
                        'success'         => !empty($machineResponse['success']),
                        'status'          => $m['runtime']['status'] ?? $status,
                        'access_ready'    => $accessReady,
                        'ip'              => $ip,
                        'uptime'          => Helpers::machineUptime($m),
                        'vmid'            => $m['vmid'] ?? null,
                        'node'            => $m['node'] ?? '',
                        'os_name'         => $osLive['name'] ?? '',
                        'access_protocol' => $accLive['protocol'],
                        'access_port'     => $accLive['port'],
                        'is_custom_port'  => $accLive['is_custom_port'],
                        'connect_hint'    => $accLive['connect_hint'],
                        'is_windows'      => $accLive['is_windows'],
                        'ci_user'         => $accLive['user'],
                        'app_access'      => Helpers::resolveAppAccessInfo($m),
                    ];
                    break;
                case 'get_metrics':
                    if (!$id) throw new \RuntimeException('Makine eşleştirmesi yok.');
                    $data = $api->getMetrics($id); break;
                case 'get_templates':
                    $cfg = Helpers::resolveParams($params);
                    $intent = Helpers::getProvisioningIntent($serviceId);
                    $preferredConn = (!empty($intent['actual_connection_id']) && vmrobot_IsUuid($intent['actual_connection_id']))
                        ? (string)$intent['actual_connection_id']
                        : ($cfg['connection_id'] ?? '');
                    $conn = Helpers::resolveConnectionUuid($params, $preferredConn);
                    $res = $api->getTemplates($conn, false);
                    if (empty($res['success'])) throw new \RuntimeException('Kurulum seçenekleri şu anda alınamıyor.');
                    $data['templates'] = Helpers::operatingSystemTemplates($res, $conn); break;
                case 'get_snapshots':
                    $res = $id ? $api->getSnapshots($id, false) : ['success'=>true,'data'=>[]];
                    if (empty($res['success'])) throw new \RuntimeException('Snapshot listesi şu anda alınamıyor.');
                    $data['snapshots'] = vmrobot_Entries($res, 'snapshots'); break;
                case 'get_backups':
                    $cfg = Helpers::resolveParams($params);
                    $backupConfigured = !empty($cfg['backup_target_id']);
                    if (!$id) {
                        $data['backups'] = [];
                        $data['backup_status'] = [
                            'state'      => 'ok',
                            'can_create' => $backupConfigured,
                            'can_manage' => false,
                            'code'       => $backupConfigured ? 'ok' : 'target_unconfigured',
                            'message'    => $backupConfigured ? '' : ($lang['vmr_backup_target_unconfigured'] ?? 'Bu ürün için yedekleme hedefi tanımlanmamış.'),
                        ];
                        break;
                    }
                    $res = $api->getMachineBackups($id, false);
                    if (!empty($res['success'])) {
                        $data['backups'] = Helpers::parseBackupList($res);
                        $data['backup_status'] = [
                            'state'      => 'ok',
                            'can_create' => $backupConfigured,
                            'can_manage' => true,
                            'code'       => $backupConfigured ? 'ok' : 'target_unconfigured',
                            'message'    => $backupConfigured ? '' : ($lang['vmr_backup_target_unconfigured'] ?? 'Bu ürün için yedekleme hedefi tanımlanmamış; yeni yedek oluşturulamaz.'),
                        ];
                    } else {
                        $licRes = in_array((int)($res['httpCode'] ?? 0), [401, 402, 403, 422], true) ? $api->getLicense(false) : null;
                        $cls = Helpers::classifyBackupAccess($res, $licRes);
                        $data['backups'] = [];
                        $data['backup_status'] = [
                            'state'      => $cls['state'],
                            'can_create' => false,
                            'can_manage' => false,
                            'code'       => $cls['code'],
                            'message'    => $cls['customer_message'],
                        ];
                    }
                    break;
                case 'get_activity_logs':
                    $data['logs'] = Helpers::getServiceActivityLogs($serviceId, $id, 25);
                    if ($id) {
                        $remote = $api->getMachineActivityLogs($id,1,50);
                        foreach ($remote['data']['logs'] ?? [] as $event) {
                            // Filter again at the final customer-output boundary.
                            if ((string)($event['machine_id'] ?? '') === (string)$id) $data['logs'][] = Helpers::formatActivityLogItem($event);
                        }
                    }
                    break;
                case 'get_ip_addresses':
                    $reason='';$data['ip_addresses']=$id?vmrobot_MachineAddresses($api,$id,$reason):[];$data['unavailable_reason']=$reason;break;
                case 'get_rdns':
                    $data['rdns'] = null;
                    $reason='';foreach ($id ? vmrobot_MachineAddresses($api, $id, $reason) : [] as $item) {
                        if (!empty($item['id']) && !empty($item['manageable']) && $item['ip'] === $ip) { $data['rdns'] = ['address'=>$item['id'], 'ip'=>$item['ip'], 'ptr'=>$item['ptr']]; break; }
                    }
                    break;
                default: throw new \RuntimeException('Bu müşteri işlemi desteklenmiyor.');
            }
            vmrobot_Json($data);
        }
        $addresses = []; $rdns = null; $rdnsUnavailableReason='';
        if ($id) { try { $addresses = vmrobot_MachineAddresses($api, $id, $rdnsUnavailableReason); } catch (\Throwable $ignored) {} }
        foreach ($addresses as $address) if (!empty($address['id']) && !empty($address['manageable']) && $address['ip'] === $ip) { $rdns = ['address'=>$address['id'], 'ip'=>$ip, 'ptr'=>$address['ptr']]; break; }
        $cfg = Helpers::resolveParams($params);
        $password = '';
        if ($service->domainstatus === 'Active' && !empty($service->password) && function_exists('decrypt')) $password = (string)decrypt($service->password);
        $osInfo = Helpers::resolveMachineOsDetails($params, $m);
        $resolvedUser = Helpers::guestUser($params, array_replace($m, ['template_name' => $osInfo['name'] ?? '']));
        $access = Helpers::resolveAccessEndpoint($m, ['os_name' => $osInfo['name'] ?? '', 'user' => $resolvedUser, 'ip' => $ip]);
        $appAccess = Helpers::resolveAppAccessInfo($m);
        $networkBridge = trim((string)($m['bridge'] ?? $m['net_bridge'] ?? $m['network_bridge'] ?? ''));
        if ($networkBridge === '') $networkBridge = 'vmbr0';
        $netRateMbps = isset($m['net_rate_mbps']) && is_numeric($m['net_rate_mbps']) && (float)$m['net_rate_mbps'] > 0
            ? (int)$m['net_rate_mbps'] : 0;
        $machine = array_merge($m, ['id'=>$id, 'name'=>$m['name'] ?? $service->domain, 'status'=>$status, 'ip_address'=>$ip, 'ci_password'=>$password]);
        $dueTime=$service->nextduedate && $service->nextduedate!=='0000-00-00'?strtotime($service->nextduedate):false;
        $hasDueDate=$dueTime!==false&&$dueTime>0;
        $currencyCode=(string)Capsule::table('tblclients')->join('tblcurrencies','tblcurrencies.id','=','tblclients.currency')->where('tblclients.id',(int)$service->userid)->value('tblcurrencies.code');
        return ['templatefile' => 'clientarea', 'vars' => [
            'LANG'=>array_merge($GLOBALS['_LANG'] ?? [], $lang), 'vmr_lang'=>$lang,
            'csrfToken'=>Helpers::getCsrfToken(), 'consoleOriginsJson'=>json_encode(vmrobot_ConsoleOrigins($params)),
            'serviceId'=>$serviceId, 'machineId'=>$id, 'machine'=>$machine,
            'error'=>$error, 'success'=>$success, 'isProvisioning'=>!$ready&&in_array($service->domainstatus,['Active','Pending'],true),
            'vmid'=>$m['vmid'] ?? '', 'status'=>$status, 'ip'=>$ip, 'vmName'=>$machine['name'],
            'cores'=>$m['cores'] ?? $cfg['cores'], 'ramMb'=>$m['memory_mb'] ?? $cfg['memory_mb'],
            'ramGb'=>round(($m['memory_mb'] ?? $cfg['memory_mb'])/1024,1), 'diskGb'=>$m['disk_gb'] ?? $cfg['disk_gb'],
            'node'=>$m['node'] ?? '', 'ciUser'=>$access['user'], 'gateway'=>$m['gateway'] ?? '',
            'accessProtocol'=>$access['protocol'], 'accessPort'=>$access['port'], 'accessIsCustomPort'=>$access['is_custom_port'],
            'accessConnectHint'=>$access['connect_hint'], 'isWindows'=>$access['is_windows'],
            'appAccess'=>$appAccess, 'backupConfigured'=>!empty($cfg['backup_target_id']),
            'networkBridge'=>$networkBridge, 'netRateMbps'=>$netRateMbps,
            'createdAt'=>$service->regdate, 'regDate'=>$service->regdate, 'nextDueDate'=>$hasDueDate?$service->nextduedate:'—', 'hasDueDate'=>$hasDueDate,'isFreeService'=>strtolower((string)$service->billingcycle)==='free account',
            'productName'=>$service->productname, 'amount'=>number_format((float)$service->amount,2),'currencyCode'=>$currencyCode,
            'passToUse'=>$password, 'uptimeSeconds'=>Helpers::machineUptime($m), 'runtimeStatus'=>$m['runtime']['status'] ?? $status, 'daysRemaining'=>$hasDueDate?max(0,(int)ceil(($dueTime-time())/86400)):null,
            'progressPercent'=>0, 'osInfo'=>$osInfo, 'osName'=>$osInfo['name'] ?? '', 'osIcon'=>$osInfo['icon'] ?? '', 'osImage'=>$osInfo['image'] ?? '',
            'templates'=>[], 'snapshots'=>[], 'backups'=>[], 'rdns'=>$rdns, 'rdnsUnavailableReason'=>$rdnsUnavailableReason,
            'activityLogs'=>Helpers::getServiceActivityLogs($serviceId,$id,25), 'ipAddresses'=>$addresses, 'backupSchedules'=>[], 'backupTargets'=>[],
        ]];
    } catch (\Throwable $e) {
        if ($ajax !== '') vmrobot_Json(['success'=>false,'error'=>$e->getMessage()],403);
        $fallbackLang = [];
        try { $fallbackLang = Helpers::getLangArray(); } catch (\Throwable $_) {}
        return ['templatefile'=>'clientarea','vars'=>[
            'LANG'=>array_merge($GLOBALS['_LANG'] ?? [], $fallbackLang), 'vmr_lang'=>$fallbackLang,
            'csrfToken'=>'', 'consoleOriginsJson'=>'[]',
            'serviceId'=>(int)($params['serviceid'] ?? 0), 'machineId'=>null, 'machine'=>[],
            'error'=>$e->getMessage(), 'success'=>null, 'isProvisioning'=>false,
            'vmid'=>'', 'status'=>'unknown', 'ip'=>'', 'vmName'=>'',
            'cores'=>0, 'ramMb'=>0, 'ramGb'=>0, 'diskGb'=>0,
            'node'=>'', 'ciUser'=>'root', 'gateway'=>'',
            'accessProtocol'=>'SSH', 'accessPort'=>22, 'accessIsCustomPort'=>false,
            'accessConnectHint'=>'', 'isWindows'=>false, 'appAccess'=>null,
            'backupConfigured'=>false, 'networkBridge'=>'vmbr0', 'netRateMbps'=>0,
            'createdAt'=>'', 'regDate'=>'', 'nextDueDate'=>'—', 'hasDueDate'=>false, 'isFreeService'=>false,
            'productName'=>'', 'amount'=>'0.00', 'currencyCode'=>'',
            'passToUse'=>'', 'uptimeSeconds'=>null, 'runtimeStatus'=>'unknown', 'daysRemaining'=>null,
            'progressPercent'=>0, 'osInfo'=>[], 'osName'=>'', 'osIcon'=>'', 'osImage'=>'',
            'templates'=>[], 'snapshots'=>[], 'backups'=>[], 'rdns'=>null, 'rdnsUnavailableReason'=>'',
            'activityLogs'=>[], 'ipAddresses'=>[], 'backupSchedules'=>[], 'backupTargets'=>[],
        ]];
    }
}

function vmrobot_Json(array $data, $status = 200)
{
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}


// =============================================================================
// 13. POWER ACTION HELPER
// =============================================================================

function vmrobot_PowerAction(array $params, $action)
{
    try {
        $params    = Helpers::hydrateParamsFromDb($params);
        $serviceId = (int) ($params['serviceid'] ?? 0);
        $machineId = Helpers::getServiceMachineId($params);

        if (!$machineId) {
            return 'Makine ID bulunamadı. Lütfen önce sunucuyu oluşturun.';
        }

        $api = Helpers::makeApi($params);
        $res = $api->powerAction($machineId, $action);

        if (!$res['success']) {
            Helpers::logServiceActivity($serviceId, $machineId, 'power_' . $action, 'Sunucuya ' . ucfirst($action) . ' komutu gönderildi (Başarısız: ' . ($res['error'] ?? '') . ').', 'failed');
            return 'İşlem Başarısız: ' . $res['error'];
        }

        Helpers::logServiceActivity($serviceId, $machineId, 'power_' . $action, 'Sunucuya ' . ucfirst($action) . ' komutu başarıyla gönderildi.', 'success');
        return 'success';
    } catch (\Throwable $e) {
        return 'Power Action Hatası: ' . $e->getMessage();
    }
}

// =============================================================================
// 14. SERVICE SINGLE SIGN-ON (VNC WEB KONSOL DOĞRUDAN ERİŞİM)
// =============================================================================

function vmrobot_ServiceSingleSignOn(array $params)
{
    // Console tickets are created only by the authenticated POST + CSRF route.
    return ['success' => false, 'errorMsg' => 'Konsolu hizmet ekranındaki Web Konsol düğmesinden açın.'];
}
