<?php

namespace VMRobot;

use WHMCS\Database\Capsule;

/**
 * VMRobot WHMCS Modülü — Yardımcı Fonksiyonlar
 */
class Helpers
{
    public static function templateLogo(string $name): string
    {
        static $logos = null;
        if ($logos === null) {
            $path = dirname(__DIR__) . '/assets/brand-logos.json';
            $logos = is_file($path) ? (json_decode((string)file_get_contents($path), true) ?: []) : [];
        }
        $name = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        $aliases = ['cloud-panel'=>'cloudpanel','cyber-panel'=>'cyberpanel','isp-manager'=>'ispmanager','isp-config'=>'ispconfig','fast-panel'=>'fastpanel','aa-panel'=>'aapanel','node-js'=>'nodejs','uptime-kuma'=>'uptime-kuma','rocky-linux'=>'rocky','alma-linux'=>'almalinux','vmware'=>'esxi'];
        $keys = array_keys($logos);
        usort($keys, static fn($a, $b) => strlen($b) <=> strlen($a));
        // Applications precede their base OS in composite template names.
        $os = ['windows','ubuntu','debian','almalinux','rocky','centos','oracle','fedora','freebsd'];
        foreach ([array_diff($keys, $os), $os] as $group) {
            foreach ($group as $key) {
                $candidates = [$key];
                foreach ($aliases as $alias => $canonical) if ($canonical === $key) $candidates[] = $alias;
                foreach ($candidates as $candidate) {
                    if (preg_match('/(?:^|-)' . preg_quote($candidate, '/') . '(?=[0-9-]|$)/', $name)) {
                        $image = $logos[$key] ?? '';
                        return is_string($image) && preg_match('~^data:image/(?:png|webp|svg\+xml);base64,[A-Za-z0-9+/=]+$~D', $image) ? $image : '';
                    }
                }
            }
        }
        return '';
    }

    public static function machineUptime(array $machine): ?int
    {
        $runtime = is_array($machine['runtime'] ?? null) ? $machine['runtime'] : [];
        $value = array_key_exists('uptime_seconds', $runtime)
            ? $machine['runtime']['uptime_seconds']
            : ($machine['uptime_seconds'] ?? $machine['uptime'] ?? null);
        return !is_bool($value) && is_numeric($value) && is_finite((float)$value) && (float)$value >= 0 && (float)$value <= PHP_INT_MAX ? (int)$value : null;
    }

    /**
     * WHMCS params array'inden API URL ve Key bilgilerini çözer.
     *
     * @param  array $params
     * @return array ['url' => string, 'key' => string]
     */
    /** Only active operating systems from the service's verified connection. */
    public static function operatingSystemTemplates(array $response, string $connection): array
    {
        if (!class_exists('\VMRobotCheckout\Catalog')) require_once __DIR__ . '/checkout/Catalog.php';
        return array_values(array_filter(\VMRobotCheckout\Catalog::rows($response, $connection),
            static fn(array $row): bool => ($row['kind'] ?? '') === 'os'));
    }

    public static function translateActionName(string $action): string
    {
        $actionLower = strtolower(trim($action));
        $map = [
            'provision_accepted' => 'Kurulum isteği kabul edildi',
            'provision_accepted_waiting_uuid' => 'Kurulum isteği kabul edildi; sunucu eşleştiriliyor',
            'provision_recovered' => 'Sunucu hizmetle yeniden eşleştirildi',
            'change_package' => 'Sunucu kaynakları güncellendi',
            'power_action' => 'Sunucu güç işlemi gönderildi',
            'provision_submitted' => 'Kurulum isteği gönderildi',
            'provision_rejected' => 'Kurulum başlatılamadı',
            'provision_failed' => 'Kurulum tamamlanamadı',
            'provision_ready' => 'Sunucu kullanıma hazır',
            'open_console' => 'VNC konsolu açıldı',
            'power_start' => 'Sunucu başlatıldı',
            'power_stop' => 'Sunucu durduruldu',
            'power_reboot' => 'Sunucu yeniden başlatıldı',
            'power_shutdown' => 'Sunucu güvenli kapatıldı',
            'reinstall' => 'İşletim sistemi yeniden kuruldu',
            'api.get' => 'Sunucu bilgileri sorgulandı',
            'api.post' => 'Sunucu işlem isteği gönderildi',
            'api.put' => 'Sunucu ayarları güncellendi',
            'api.patch' => 'Sunucu ayarları güncellendi',
            'api.delete' => 'Silme isteği gönderildi',
            'provisioning.prepared' => 'Kurulum bilgileri hazırlandı',
            'provisioning.submitted' => 'Kurulum isteği gönderildi',
            'provisioning.identified' => 'Sunucu hizmetle eşleştirildi',
            'provisioning.accepted_waiting_uuid' => 'Kurulum isteği kabul edildi',
            'provisioning.ready' => 'Sunucu kullanıma hazır',
            'provisioning.active' => 'Hizmet etkinleştirildi',
            'provisioning.scheduler_failed' => 'Kurulum takibi başlatılamadı',
            'provisioning.scheduler_unavailable' => 'Kurulum takip hizmetine ulaşılamadı',
            'connection.verified' => 'Sunucu bağlantısı doğrulandı',
            'connection.failed' => 'Sunucu bağlantısı kurulamadı',
            'client.action_failed' => 'Sunucu işlemi tamamlanamadı',
            'service.cancelled' => 'Hizmet iptal edildi',
            'machine.start'       => 'Sunucu Başlatıldı',
            'machine.started'     => 'Sunucu Başlatıldı',
            'server.start'        => 'Sunucu Başlatıldı',
            'server.started'      => 'Sunucu Başlatıldı',
            'machine.stop'        => 'Sunucu Durduruldu (Zorla)',
            'machine.stopped'     => 'Sunucu Durduruldu (Zorla)',
            'server.stop'         => 'Sunucu Durduruldu (Zorla)',
            'server.stopped'      => 'Sunucu Durduruldu (Zorla)',
            'machine.reboot'      => 'Sunucu Yeniden Başlatıldı',
            'machine.rebooted'    => 'Sunucu Yeniden Başlatıldı',
            'server.reboot'       => 'Sunucu Yeniden Başlatıldı',
            'server.rebooted'     => 'Sunucu Yeniden Başlatıldı',
            'machine.shutdown'    => 'Sunucu Güvenli Kapatıldı',
            'machine.shutdowned'  => 'Sunucu Güvenli Kapatıldı',
            'server.shutdown'     => 'Sunucu Güvenli Kapatıldı',
            'machine.create'      => 'Sunucu Kuruldu',
            'machine.created'     => 'Sunucu Kuruldu',
            'machine created'     => 'Sunucu Kuruldu',
            'machine.destroy'     => 'Sunucu Silindi',
            'machine.destroyed'   => 'Sunucu Silindi',
            'machine.delete'      => 'Sunucu Silindi',
            'machine.deleted'     => 'Sunucu Silindi',
            'machine deleted'     => 'Sunucu Silindi',
            'machine.reinstall'   => 'İşletim Sistemi Yeniden Kuruldu',
            'machine.reinstalled' => 'İşletim Sistemi Yeniden Kuruldu',
            'machine reinstalled' => 'İşletim Sistemi Yeniden Kuruldu',
            'snapshot.create'     => 'Snapshot Alındı',
            'snapshot.created'    => 'Snapshot Alındı',
            'snapshot.rollback'   => 'Snapshot Geri Yüklendi',
            'snapshot.deleted'    => 'Snapshot Silindi',
            'backup.create'       => 'Yedek Alındı',
            'backup.created'      => 'Yedek Alındı',
            'backup.restore'      => 'Yedek Geri Yüklendi',
            'backup.restored'     => 'Yedek Geri Yüklendi',
            'backup.delete'       => 'Yedek Silindi',
            'backup.deleted'      => 'Yedek Silindi',
            'password.change'     => 'Root Parolası Değiştirildi',
            'password.changed'    => 'Root Parolası Değiştirildi',
            'rdns.update'         => 'Reverse DNS Güncellendi',
            'rdns.updated'        => 'Reverse DNS Güncellendi',
            'module.tested'       => 'Modül Bağlantısı Test Edildi',
            'branding.updated'    => 'Marka Ayarları Güncellendi',
            'connection.added'    => 'Sunucu Kümeye Eklendi',
            'api_key.created'     => 'API Anahtarı Oluşturuldu',
            'api_key.revoked'     => 'API Anahtarı İptal Edildi',
        ];

        if (isset($map[$actionLower])) {
            return $map[$actionLower];
        }

        if (preg_match('/[çğıöşüÇĞİÖŞÜ]/u', $action) && !preg_match('/[{}<>]/', $action)) return mb_substr(trim($action), 0, 150);
        return 'Sunucu işlemi';
    }


    public static function getCredentials(array $params)
    {
        $url = trim((string)($params['serverhostname'] ?? $params['serverip'] ?? ''));
        if ($url === '') $url = trim((string)($params['serverip'] ?? ''));
        // WHMCS module parameters already contain the decrypted server password.
        $key = trim((string)($params['serveraccesshash'] ?? ''));
        if ($key === '') $key = trim((string)($params['serverpassword'] ?? ''));
        $serverId = (int)($params['serverid'] ?? 0);
        $serviceId = (int)($params['serviceid'] ?? 0);
        if (($url === '' || $key === '') && class_exists('\\WHMCS\\Database\\Capsule')) {
            if (!$serverId && $serviceId) $serverId = (int)Capsule::table('tblhosting')->where('id', $serviceId)->value('server');
            if ($serverId) {
                $server = Capsule::table('tblservers')->where('id', $serverId)->where('type', 'vmrobot')->first();
                if (!$server) throw new \RuntimeException('The bound VMRobot server does not exist.');
                if ($url === '') $url = trim((string)($server->hostname ?: $server->ipaddress));
                if ($key === '') {
                    $key = trim((string)($server->accesshash ?? ''));
                    if ($key === '' && !empty($server->password)) {
                        if (!function_exists('decrypt')) throw new \RuntimeException('WHMCS password decryption is unavailable.');
                        $key = trim((string)decrypt($server->password));
                    }
                }
            }
        }
        // Retain only explicitly configured legacy credentials, never pick another server.
        if ($url === '' && preg_match('#^https?://#i', (string)($params['configoption1'] ?? ''))) {
            $url = trim((string)$params['configoption1']);
            if ($key === '') $key = trim((string)($params['configoption2'] ?? ''));
        }
        $key = trim((string)preg_replace('/^Bearer\s+/i', '', $key));
        if ($url !== '' && !preg_match('#^https?://#i', $url)) $url = 'https://' . $url;
        if ($url === '' || $key === '' || preg_match('/[\x00-\x20\x7f]/', $key)) throw new \RuntimeException('A valid bound VMRobot HTTPS server and API token are required.');
        return ['url' => rtrim($url, '/'), 'key' => $key];
    }

    /**
     * Params array'inden API nesnesi oluşturur.
     *
     * @param  array $params
     * @return Api
     */
    public static function makeApi(array $params)
    {
        $creds = self::getCredentials($params);
        $serviceId = (int)($params['serviceid'] ?? 0);
        if ($serviceId) {
            $intent = self::getProvisioningIntent($serviceId);
            if (!empty($intent['scope']) && !hash_equals((string)$intent['scope'], self::credentialScope($params))) throw new \RuntimeException('Persisted service API binding has changed.');
        }
        return new Api($creds['key'], $creds['url']);
    }

    /**
     * Eksik ürün ve sunucu yapılandırmalarını veritabanından tamamlar.
     *
     * @param  array $params
     * @return array
     */
    public static function hydrateParamsFromDb(array $params)
    {
        if (!class_exists('\WHMCS\Database\Capsule')) {
            return $params;
        }

        try {
            $packageId = (int) ($params['packageid'] ?? 0);
            $serviceId = (int) ($params['serviceid'] ?? 0);

            if (!$packageId && $serviceId) {
                $hosting = Capsule::table('tblhosting')->where('id', $serviceId)->first();
                if ($hosting) {
                    $packageId = (int) $hosting->packageid;
                    $params['packageid'] = $packageId;
                    if (!empty($hosting->username) && empty($params['username'])) {
                        $params['username'] = $hosting->username;
                    }
                }
            }

            if ($packageId) {
                self::ensureCustomFieldExists($packageId);

                $prod = Capsule::table('tblproducts')->where('id', $packageId)->first();
                if ($prod) {
                    for ($i = 1; $i <= 8; $i++) {
                        $key = 'configoption' . $i;
                        if ((!array_key_exists($key, $params) || $params[$key] === '') && isset($prod->$key) && $prod->$key !== '') {
                            $params[$key] = $prod->$key;
                        }
                    }
                }
            }
        } catch (\Throwable $t) {}

        return $params;
    }

    /**
     * Ürüne ait vmrobot_machine_id custom field'ının varlığını doğrular ve yoksa oluşturur.
     *
     * @param  int $packageId
     * @return void
     */
    public static function ensureCustomFieldExists($packageId)
    {
        static $checkedPackages = [];
        $packageId = (int) $packageId;
        if (!$packageId || isset($checkedPackages[$packageId]) || !class_exists('\WHMCS\Database\Capsule')) {
            return;
        }
        $checkedPackages[$packageId] = true;

        try {
            $exists = Capsule::table('tblcustomfields')
                ->where('relid', $packageId)
                ->whereIn('fieldname', ['vmrobot_machine_id', 'machine_id'])
                ->where('type', 'product')
                ->exists();

            if (!$exists) {
                Capsule::table('tblcustomfields')->insert([
                    'type'        => 'product',
                    'relid'       => $packageId,
                    'fieldname'   => 'vmrobot_machine_id',
                    'fieldtype'   => 'text',
                    'description' => 'VMRobot Makine UUID (Otomatik)',
                    'adminonly'   => 'on',
                    'required'    => '',
                    'showorder'   => '',
                    'showinvoice' => '',
                    'sortorder'   => 99,
                ]);
            }

            $tplExists = Capsule::table('tblcustomfields')
                ->where('relid', $packageId)
                ->whereIn('fieldname', ['vmrobot_template', 'os_template'])
                ->where('type', 'product')
                ->exists();

            if (!$tplExists) {
                Capsule::table('tblcustomfields')->insert([
                    'type'        => 'product',
                    'relid'       => $packageId,
                    'fieldname'   => 'vmrobot_template',
                    'fieldtype'   => 'text',
                    'description' => 'VMRobot İşletim Sistemi Şablonu (Otomatik)',
                    'adminonly'   => 'on',
                    'required'    => '',
                    'showorder'   => '',
                    'showinvoice' => '',
                    'sortorder'   => 98,
                ]);
            }
        } catch (\Throwable $t) {}
    }

    /**
     * configoption1..8 ve Configurable Options üzerinden modül parametrelerini çözer.
     *
     * @param  array $params
     * @return array
     */
    public static function resolveParams(array $params)
    {
        // --- Configurable Options (müşteri siparişinden gelen seçimler) ---
        $options = $params['configoptions'] ?? [];

        $getOpt = function ($keys, $default = '') use ($options) {
            foreach ((array) $keys as $k) {
                foreach ($options as $optKey => $optVal) {
                    if (strcasecmp((string)$k, (string)$optKey) === 0 && $optVal !== '' && $optVal !== null) {
                        if (is_string($optVal) && strpos($optVal, '|') !== false) {
                            $parts = explode('|', $optVal, 2);
                            return trim($parts[0]);
                        }
                        return $optVal;
                    }
                }
            }
            return $default;
        };

        // --- Eski Layout Algılama ---
        // configoption1 bir URL / domain içeriyorsa eski 8'li düzene geç: 
        //   opt1=api_url, opt2=api_key, opt3=connection_id, opt4=template_id,
        //   opt5=cores, opt6=memory_mb, opt7=disk_gb, opt8=pool
        $opt1 = (string) ($params['configoption1'] ?? '');
        $isLegacyLayout = (
            !empty($opt1) &&
            (strpos($opt1, 'http') === 0 || strpos($opt1, 'vmrobot') !== false ||
             strpos($opt1, '.io') !== false || strpos($opt1, '.com') !== false ||
             strpos($opt1, '.net') !== false || strpos($opt1, '://') !== false)
        );

        $backupTargetId = '';
        $planId = '';

        if ($isLegacyLayout) {
            // Eski 8'li layout
            $connectionId = $getOpt(
                ['connection_id', 'connection', 'proxmox', 'bağlanti', 'baglatni', 'node'],
                $params['configoption3'] ?? ''
            );
            $templateId = $getOpt(
                ['template_id', 'template', 'os', 'operating_system', 'isletim_sistemi',
                 'Operating System', 'İşletim Sistemi', 'Isletim Sistemi', 'Şablon', 'Sablon', 'os_template'],
                $params['configoption4'] ?? ''
            );
            $cores  = $getOpt(['cores', 'cpu', 'cpu_cores', 'cekirdek'], $params['configoption5'] ?? 0);
            $memory = $getOpt(['memory_mb', 'memory', 'ram', 'ram_mb'],  $params['configoption6'] ?? 0);
            $disk   = $getOpt(['disk_gb', 'disk', 'storage', 'hdd', 'ssd', 'alan'], $params['configoption7'] ?? 0);
            $pool   = $getOpt(['resource_pool_id', 'pool', 'pool_id', 'havuz'], $params['configoption8'] ?? '');
        } else {
            // Yeni 8'li layout (güvenli, tblservers ile):
            //   opt1=connection_id, opt2=template_id, opt3=cores, opt4=memory_mb,
            //   opt5=disk_gb, opt6=resource_pool_id, opt7=backup_target_id, opt8=plan_id
            $connectionId = $getOpt(
                ['connection_id', 'connection', 'proxmox', 'bağlanti', 'baglatni', 'node'],
                $params['configoption1'] ?? ''
            );
            // OS seçimi: Configurable Options'tan önce, yoksa varsayılan template_id
            $templateId = $getOpt(
                ['template_id', 'template', 'os', 'operating_system', 'isletim_sistemi',
                 'Operating System', 'İşletim Sistemi', 'Isletim Sistemi', 'Şablon', 'Sablon',
                 'os_template', 'OS', 'Template', 'işletim sistemi', 'OS Template'],
                $params['configoption2'] ?? ''
            );
            $cores  = $getOpt(['cores', 'cpu', 'cpu_cores', 'cekirdek'], $params['configoption3'] ?? 0);
            $memory = $getOpt(['memory_mb', 'memory', 'ram', 'ram_mb'],  $params['configoption4'] ?? 0);
            $disk   = $getOpt(['disk_gb', 'disk', 'storage', 'hdd', 'ssd', 'alan'], $params['configoption5'] ?? 0);
            $pool   = $getOpt(['resource_pool_id', 'pool', 'pool_id', 'havuz'], $params['configoption6'] ?? '');
            // Sunucu tarafı ürün politikaları: müşteri configoptions ile ezilemez
            $backupTargetId = trim((string)($params['configoption7'] ?? ''));
            $planId = trim((string)($params['configoption8'] ?? ''));
        }

        // Customer's native order field takes precedence over the product default.
        foreach (($params['customfields'] ?? []) as $fieldName => $fieldValue) {
            $key=explode('|',(string)$fieldName,2)[0];
            if (in_array($key,['vmrobot_order_template','İşletim Sistemi / Uygulama'],true) && is_string($fieldValue) && trim($fieldValue)!=='') $templateId=trim($fieldValue);
        }
        return [
            'connection_id'    => trim((string)$connectionId),
            'template_id'      => trim((string)$templateId),
            'cores'            => self::parseResource($cores, 'cores'),
            'memory_mb'        => self::parseResource($memory, 'memory'),
            'disk_gb'          => self::parseResource($disk, 'disk'),
            'resource_pool_id' => trim((string)$pool),
            'backup_target_id' => self::isUuid($backupTargetId) ? strtolower($backupTargetId) : '',
            'plan_id'          => self::isUuid($planId) ? strtolower($planId) : '',
            '_legacy_layout'   => $isLegacyLayout,
        ];
    }

    /**
     * Proxmox Bağlantı UUID'sini belirler.
     *
     * @param  array       $params
     * @param  string      $rawConnectionInput
     * @param  string|null $errorMsg
     * @return string|null
     */
    public static function resolveConnectionUuid(array $params, $rawConnectionInput, &$errorMsg = null)
    {
        $raw = trim(explode('|', (string)$rawConnectionInput, 2)[0]);
        if ($raw === '') { $errorMsg = 'An explicit Proxmox connection is required.'; return null; }
        $res = self::makeApi($params)->getConnections(false);
        if (empty($res['success'])) { $errorMsg = 'Proxmox connections could not be validated.'; return null; }
        $entries = $res['data']['entries'] ?? $res['data'] ?? [];
        $matches = [];
        foreach ($entries as $entry) {
            if (!is_array($entry) || !self::isUuid($entry['id'] ?? '')) continue;
            if (strcasecmp((string)$entry['id'], $raw) === 0 || strcasecmp(trim((string)($entry['name'] ?? '')), $raw) === 0) $matches[] = strtolower($entry['id']);
        }
        if (count($matches) === 1) return $matches[0];
        $errorMsg = 'The configured Proxmox connection is missing or ambiguous.';
        return null;
    }

    /**
     * OS Şablon UUID'sini belirler.
     *
     * @param  array       $params
     * @param  string      $connectionId
     * @param  string      $rawTemplateInput
     * @param  string|null $errorMsg
     * @return string|null
     */
    public static function resolveTemplateUuid(array $params, $connectionId, $rawTemplateInput, &$errorMsg = null, ?array &$selectedTemplate = null)
    {
        $raw = trim(explode('|', (string)$rawTemplateInput, 2)[0]);
        if (!self::isUuid($connectionId)) { $errorMsg = 'A valid connection is required.'; return null; }
        $res = self::makeApi($params)->getTemplates($connectionId, false);
        if (empty($res['success'])) { $errorMsg = 'OS templates could not be validated.'; return null; }
        if (!class_exists('\VMRobotCheckout\Catalog')) require_once __DIR__ . '/checkout/Catalog.php';
        $entries = $res['data']['entries'] ?? $res['data'] ?? [];
        $matches = []; $eligible = [];
        foreach ($entries as $entry) {
            if (!is_array($entry) || !self::isUuid($entry['id'] ?? '')) continue;
            $boundConnection = $entry['connection_id'] ?? $entry['connectionId'] ?? $entry['proxmox_connection_id'] ?? '';
            if ($boundConnection !== '' && strcasecmp((string)$boundConnection, $connectionId) !== 0) continue;
            if (!\VMRobotCheckout\Catalog::isRowAvailable($entry)) continue;
            $eligible[]=$entry;
            if (strcasecmp((string)$entry['id'], $raw) === 0 || strcasecmp(trim((string)($entry['name'] ?? '')), $raw) === 0 || (ctype_digit($raw) && isset($entry['vmid']) && (string)$entry['vmid'] === $raw)) $matches[] = $entry;
        }
        if ($raw==='') {
            foreach($eligible as $entry)if(in_array($entry['is_default']??$entry['default']??false,[true,1,'1'],true)){$selectedTemplate=$entry;return strtolower($entry['id']);}
            if($eligible){$selectedTemplate=$eligible[0];return strtolower($eligible[0]['id']);}
        }
        if (count($matches) === 1) {$selectedTemplate=$matches[0];return strtolower($matches[0]['id']);}

        $errorMsg = 'The configured OS template is missing or ambiguous in this connection (' . $raw . ').';
        return null;
    }

    /**
     * Deterministik & Benzersiz VM Adı üretir.
     *
     * @param  string $domain
     * @param  int    $serviceId
     * @return string
     */
    public static function sanitizeVmName($domain, $serviceId)
    {
        $serviceId = (int) $serviceId;
        $salt = substr(md5('vmr_salt_' . $serviceId), 0, 6);

        $domainClean = strtolower(trim((string) $domain));
        $domainClean = preg_replace('/[^a-z0-9\-]/', '-', $domainClean);
        $domainClean = preg_replace('/-+/', '-', $domainClean);
        $domainClean = trim((string) $domainClean, '-');

        if (!empty($domainClean) && strlen($domainClean) >= 2 && $domainClean !== 'default') {
            if (strlen($domainClean) > 25) {
                $domainClean = substr($domainClean, 0, 25);
            }
            return 'vps-' . $serviceId . '-' . $domainClean . '-' . $salt;
        }

        return 'vps-' . $serviceId . '-' . $salt;
    }

    /**
     * WHMCS Servisine ait VMRobot makine UUID'sini bulur.
     *
     * @param  array $params
     * @return string|null
     */
    public static function getServiceMachineId(array $params)
    {
        $serviceId = (int)($params['serviceid'] ?? 0);
        if ($serviceId && class_exists('\\WHMCS\\Database\\Capsule')) {
            $hosting = Capsule::table('tblhosting')->where('id', $serviceId)->first();
            if (!$hosting) return null;
            if (self::isUuid($hosting->username ?? '')) {
                $id = strtolower(trim($hosting->username));
                $intent = self::getProvisioningIntent($serviceId);
                if (!empty($intent['machine_id']) && strtolower((string)$intent['machine_id']) !== $id) throw new \RuntimeException('Conflicting persisted VM bindings.');
                return $id;
            }
            $fields = Capsule::table('tblcustomfieldsvalues')
                ->join('tblcustomfields', 'tblcustomfields.id', '=', 'tblcustomfieldsvalues.fieldid')
                ->where('tblcustomfieldsvalues.relid', $serviceId)->where('tblcustomfields.relid', (int)$hosting->packageid)
                ->where('tblcustomfields.type', 'product')->where('tblcustomfields.adminonly', 'on')
                ->whereIn('tblcustomfields.fieldname', ['vmrobot_machine_id', 'machine_id'])
                ->pluck('tblcustomfieldsvalues.value');
            $ids = [];
            foreach ($fields as $value) if (self::isUuid($value)) $ids[strtolower(trim($value))] = true;
            return count($ids) === 1 ? key($ids) : null;
        }
        // Native module parameters are trusted only when no persistence layer is present.
        return self::isUuid($params['username'] ?? '') ? strtolower(trim($params['username'])) : null;
    }

    /**
     * Makine UUID'sini DB ve Custom Fields'a kaydeder.
     *
     * @param  int    $serviceId
     * @param  string $machineId
     * @return void
     */
    public static function saveServiceMachineId($serviceId, $machineId)
    {
        $serviceId = (int)$serviceId;
        if (!$serviceId || !self::isUuid($machineId) || !class_exists('\\WHMCS\\Database\\Capsule')) throw new \RuntimeException('A valid persistent service and machine UUID are required.');
        $machineId = strtolower(trim($machineId));
        Capsule::connection()->transaction(function () use ($serviceId, $machineId) {
            $hosting = Capsule::table('tblhosting')->where('id', $serviceId)->lockForUpdate()->first();
            if (!$hosting) throw new \RuntimeException('Service no longer exists.');
            if (self::isUuid($hosting->username ?? '') && strtolower($hosting->username) !== $machineId) throw new \RuntimeException('Refusing to replace a persisted VM binding.');
            Capsule::table('tblhosting')->where('id', $serviceId)->update(['username' => $machineId]);
            self::ensureCustomFieldExists((int)$hosting->packageid);
            $cf = Capsule::table('tblcustomfields')->where('relid', $hosting->packageid)->where('type', 'product')->where('fieldname', 'vmrobot_machine_id')->first();
            if ($cf) Capsule::table('tblcustomfieldsvalues')->updateOrInsert(['fieldid' => $cf->id, 'relid' => $serviceId], ['value' => $machineId]);
        });
    }

    /**
     * Hizmete ait IP adresini tblhosting tablosuna kaydeder.
     *
     * @param  int    $serviceId
     * @param  string $ip
     * @return void
     */
    public static function saveServiceIpAddress($serviceId, $ip)
    {
        $serviceId = (int) $serviceId;
        $ip = trim((string) $ip);

        if (!$serviceId || !filter_var($ip, FILTER_VALIDATE_IP) || $ip === '0.0.0.0') {
            return;
        }

        if (class_exists('\WHMCS\Database\Capsule')) {
            try {
                Capsule::table('tblhosting')
                    ->where('id', $serviceId)
                    ->update([
                        'dedicatedip' => $ip,
                        // Preserve separately assigned IPs; dedicatedip is the primary address.
                    ]);
            } catch (\Throwable $t) {
                if (function_exists('logModuleCall')) {
                    logModuleCall('vmrobot', 'saveServiceIpAddress_DB_Error', ['serviceId' => $serviceId, 'ip' => $ip], $t->getMessage());
                }
            }
        }
    }

    /**
     * Hizmete ait makine UUID ve IP bilgilerini sıfırlar.
     *
     * @param  int $serviceId
     * @return void
     */
    public static function clearServiceMachineId($serviceId)
    {
        $serviceId = (int) $serviceId;
        if (!$serviceId) return;

        if (class_exists('\WHMCS\Database\Capsule')) {
            try {
                Capsule::table('tblhosting')
                    ->where('id', $serviceId)
                    ->update(['username' => '', 'dedicatedip' => '', 'assignedips' => '']);
                Capsule::table('tblcustomfieldsvalues')->where('relid', $serviceId)->whereIn('fieldid', Capsule::table('tblcustomfields')->where('type', 'product')->whereIn('fieldname', ['vmrobot_machine_id', 'machine_id'])->pluck('id')->all())->update(['value' => '']);
                $intent = self::getProvisioningIntent($serviceId);
                if ($intent) self::saveProvisioningIntent($serviceId, ['state' => 'terminated']);
            } catch (\Throwable $t) {
                if (function_exists('logModuleCall')) {
                    logModuleCall('vmrobot', 'clearServiceMachineId_DB_Error', ['serviceId' => $serviceId], $t->getMessage());
                }
            }
        }
    }

    /**
     * Eşzamanlı VM oluşturma isteklerini önlemek için atomik kilit alır.
     *
     * @param  int $serviceId
     * @param  int $timeoutSeconds
     * @return bool Kilidin başarıyla alınıp alınmadığı
     */
    public static function acquireProvisioningLock($serviceId, $timeoutSeconds = 60)
    {
        $serviceId = (int)$serviceId;
        if (!$serviceId || !class_exists('\\WHMCS\\Database\\Capsule')) return false;
        $key = self::serviceLockKey($serviceId);
        if (isset(self::$ownedProvisioningLocks[$serviceId])) return false;
        try {
            $row = Capsule::connection()->selectOne('SELECT GET_LOCK(?, 0) AS acquired', [$key], false);
            if ((int)($row->acquired ?? 0) !== 1) return false;
            self::$ownedProvisioningLocks[$serviceId] = $key;
            return true;
        } catch (\Throwable $e) { return false; }
    }

    /**
     * Servisin şu anda aktif bir oluşturma kilidi altında olup olmadığını kontrol eder.
     *
     * @param  int $serviceId
     * @param  int $timeoutSeconds
     * @return bool
     */
    public static function isProvisioningLocked($serviceId, $timeoutSeconds = 60)
    {
        if (!(int)$serviceId || !class_exists('\\WHMCS\\Database\\Capsule')) return true;
        try {
            $row = Capsule::connection()->selectOne('SELECT IS_FREE_LOCK(?) AS free_lock', [self::serviceLockKey((int)$serviceId)], false);
            return (int)($row->free_lock ?? 0) !== 1;
        } catch (\Throwable $e) { return true; }
    }

    /**
     * Oluşturma kilidini serbest bırakır (hata veya iptal durumunda).
     *
     * @param  int $serviceId
     * @return void
     */
    public static function releaseProvisioningLock($serviceId)
    {
        $serviceId = (int)$serviceId;
        if (!isset(self::$ownedProvisioningLocks[$serviceId])) return;
        try { Capsule::connection()->selectOne('SELECT RELEASE_LOCK(?) AS released', [self::$ownedProvisioningLocks[$serviceId]], false); }
        finally { unset(self::$ownedProvisioningLocks[$serviceId]); }
    }

    /**
     * Çoklu Proxmox bağlantılı kaynak havuzu üyelerinin doğrulanmış connection UUID listesini çözer.
     *
     * @param  Api    $api
     * @param  string $poolId
     * @return array<int, string>
     */
    public static function poolMemberConnectionIds(Api $api, string $poolId): array
    {
        $poolId = strtolower(trim($poolId));
        if (!self::isUuid($poolId)) return [];
        $res = $api->getPools(false);
        if (empty($res['success']) || !is_array($res['data'] ?? null)) return [];
        $data = $res['data'];
        $entries = $data['entries'] ?? $data['pools'] ?? $data['data'] ?? (isset($data[0]) ? $data : []);
        if (!is_array($entries)) return [];

        $ids = [];
        $addId = static function ($candidate) use (&$ids): void {
            if (is_string($candidate) && self::isUuid($candidate)) {
                $ids[strtolower(trim($candidate))] = true;
            }
        };

        foreach ($entries as $pool) {
            if (!is_array($pool)) continue;
            $pid = strtolower(trim((string)($pool['id'] ?? $pool['pool_id'] ?? '')));
            if ($pid !== $poolId) continue;

            foreach (['connection_id', 'connectionId', 'proxmox_connection_id', 'proxmoxConnectionId'] as $singleKey) {
                $addId($pool[$singleKey] ?? null);
            }
            foreach (['connection_ids', 'connectionIds', 'proxmox_connection_ids'] as $listKey) {
                if (is_array($pool[$listKey] ?? null)) {
                    foreach ($pool[$listKey] as $cid) $addId($cid);
                }
            }
            foreach (['connections', 'members', 'nodes', 'targets'] as $nestedKey) {
                if (!is_array($pool[$nestedKey] ?? null)) continue;
                foreach ($pool[$nestedKey] as $member) {
                    if (is_string($member)) {
                        $addId($member);
                    } elseif (is_array($member)) {
                        foreach (['connection_id', 'connectionId', 'proxmox_connection_id', 'id'] as $mk) {
                            if ($mk === 'id' && $nestedKey !== 'connections') continue;
                            $addId($member[$mk] ?? null);
                        }
                    }
                }
            }
            break;
        }
        return array_keys($ids);
    }

    /**
     * API üzerinden servise ait açılmış makineyi bulur.
     * Çoklu Proxmox havuzlarında (Panel 1.6.25+) doğrulama sınırı kaldırılmaz:
     * ya doğrudan intent.connection_id eşleşmeli ya da intent.resource_pool_id üyeliği API üzerinden doğrulanmalıdır.
     *
     * @param  array  $params
     * @param  int    $serviceId
     * @param  string $expectedVmName
     * @param  int    $maxRetries
     * @return array|null
     */
    public static function findExistingMachine(array $params, $serviceId, $expectedVmName = '', $maxRetries = 1)
    {
        $intent = self::getProvisioningIntent((int)$serviceId);
        return self::findExistingMachineWithApi(self::makeApi($params), $intent, self::credentialScope($params), (string)$expectedVmName);
    }

    /**
     * Test edilebilir dahili kurtarma eşleştiricisi (doğrudan API nesnesi ile çalışır).
     */
    public static function findExistingMachineWithApi(Api $api, array $intent, string $expectedScope, string $expectedVmName = ''): ?array
    {
        if (empty($intent['name']) || empty($intent['scope']) || !hash_equals((string)$intent['scope'], $expectedScope)) return null;
        if (empty($intent['name_token']) || !preg_match('/^[a-z2-7]{13}$/D', (string)$intent['name_token']) || !str_ends_with((string)$intent['name'], (string)$intent['name_token'])) return null;
        if ($expectedVmName !== '' && $expectedVmName !== $intent['name']) return null;
        if (!in_array($intent['state'] ?? '', ['submitted', 'accepted', 'ready', 'uncertain'], true)) return null;

        $intentConn = strtolower(trim((string)($intent['connection_id'] ?? '')));
        $intentPool = strtolower(trim((string)($intent['resource_pool_id'] ?? '')));
        $intentMachineId = self::isUuid($intent['machine_id'] ?? '') ? strtolower(trim((string)$intent['machine_id'])) : '';
        $poolConnections = null; // Lazy-loaded only when a cross-connection pool match is encountered.
        $matches = [];

        // A failed or truncated scan must never establish a binding.
        for ($page = 1; $page <= 100; $page++) {
            $res = $api->getMachines($page, 100, false);
            if (empty($res['success']) || !is_array($res['data'] ?? null)) return null;
            $data = $res['data'];
            $entries = $data['entries'] ?? $data['machines'] ?? (isset($data[0]) || $data === [] ? $data : null);
            if (!is_array($entries)) return null;
            foreach ($entries as $entry) {
                if (!is_array($entry) || !self::isUuid($entry['id'] ?? '') || (string)($entry['name'] ?? '') !== $intent['name']) continue;
                $entryId = strtolower(trim((string)$entry['id']));
                if ($intentMachineId !== '' && $entryId !== $intentMachineId) return null;

                $connection = strtolower(trim((string)($entry['connection_id'] ?? $entry['connectionId'] ?? $entry['proxmox_connection_id'] ?? '')));
                $entryPool  = strtolower(trim((string)($entry['resource_pool_id'] ?? $entry['resourcePoolId'] ?? $entry['pool_id'] ?? $entry['poolId'] ?? '')));

                $connMatch = ($connection !== '' && $intentConn !== '' && $connection === $intentConn);
                $poolMatch = false;
                if (!$connMatch && self::isUuid($intentPool)) {
                    if ($entryPool !== '' && $entryPool === $intentPool) {
                        $poolMatch = true;
                    } elseif ($connection !== '') {
                        if ($poolConnections === null) {
                            $poolConnections = self::poolMemberConnectionIds($api, $intentPool);
                        }
                        if (in_array($connection, $poolConnections, true)) {
                            $poolMatch = true;
                        }
                    }
                }

                if (!$connMatch && !$poolMatch) return null;
                $matches[$entryId] = $entry;
            }
            if (count($matches) > 1) return null;
            $lastPage = (int)($data['last_page'] ?? $data['pagination']['last_page'] ?? 0);
            $total = (int)($data['total'] ?? $data['pagination']['total'] ?? 0);
            if (($lastPage && $page >= $lastPage) || ($total && $page * 100 >= $total) || count($entries) < 100) return count($matches) === 1 ? reset($matches) : null;
        }
        return null;
    }

    /**
     * Makine durumunu ve access_ready bilgisini çeker.
     *
     * @param  array  $params
     * @param  string $machineId
     * @return array
     */
    public static function getMachineDetailsWithAccessReady(array $params, $machineId)
    {
        $api = self::makeApi($params);
        $mr = $api->getMachine($machineId, false);
        if (!$mr['success']) {
            return $mr;
        }

        $machine = $mr['data'] ?? [];
        if (!is_array($machine) || strcasecmp((string)($machine['id'] ?? ''), (string)$machineId) !== 0) return ['success'=>false,'data'=>null,'httpCode'=>0,'error'=>'Machine UUID mismatch.'];
        $accessReady = null;

        // 1. Single-endpoint response'unda bilinen key'leri tara
        foreach (['accessReady', 'access_ready', 'sshReady', 'ssh_ready', 'is_ready'] as $key) {
            if (array_key_exists($key, $machine) && $machine[$key] !== null) {
                $accessReady = self::normalizeBoolField($machine[$key]);
                break;
            }
        }

        $vmid = (int) ($machine['vmid'] ?? 0);
        $st   = strtolower((string) ($machine['status'] ?? ''));
        $mIp  = trim((string) ($machine['ip_address'] ?? $machine['ipAddress'] ?? ''));
        $hasIp = (!empty($mIp) && $mIp !== 'Atanmadı' && $mIp !== '0.0.0.0');

        // The public detail endpoint can omit readiness even when the guest is running.
        // Read the exact UUID from the paginated list; running alone never proves access.
        if ($accessReady === null) {
            for ($page=1;$page<=50;$page++) {
                $listRes = $api->getMachines($page,100,false);
                if (empty($listRes['success']) || !is_array($listRes['data']??null)) break;
                $list=$listRes['data'];
                $entries = $list['entries'] ?? (isset($list[0]) || $list===[] ? $list : []);
                if (is_array($entries)) {
                    foreach ($entries as $entry) {
                        if (strcasecmp((string)($entry['id'] ?? ''),(string)$machineId)===0) {
                            // Reuse non-secret metadata from this exact UUID instead of
                            // requesting the catalog again while rendering the first page.
                            foreach ([
                                'template_name'      => ['template_name', 'templateName'],
                                'memory_mb'          => ['memory_mb', 'memoryMb'],
                                'disk_gb'            => ['disk_gb', 'diskGb'],
                                'connection_id'      => ['connection_id', 'connectionId', 'proxmox_connection_id'],
                                'resource_pool_id'   => ['resource_pool_id', 'resourcePoolId', 'pool_id'],
                                'ssh_port'           => ['ssh_port', 'sshPort'],
                                'rdp_port'           => ['rdp_port', 'rdpPort'],
                                'access_port'        => ['access_port', 'accessPort', 'connection_port', 'connectionPort'],
                                'access_protocol'    => ['access_protocol', 'accessProtocol', 'connection_protocol', 'connectionProtocol'],
                                'os_family'          => ['os_family', 'osFamily'],
                                'ci_user'            => ['ci_user', 'ciUser'],
                                'app_ready'          => ['app_ready', 'appReady'],
                                'application_ready'  => ['application_ready', 'applicationReady'],
                                'application_status' => ['application_status', 'applicationStatus', 'app_status', 'appStatus'],
                                'app_url'            => ['app_url', 'appUrl', 'application_url', 'applicationUrl'],
                                'bridge'             => ['bridge', 'net_bridge', 'network_bridge'],
                                'net_rate_mbps'      => ['net_rate_mbps', 'netRateMbps', 'bandwidth_limit_mbps'],
                            ] as $target => $aliases) {
                                if (isset($machine[$target]) && $machine[$target] !== '' && $machine[$target] !== null) continue;
                                foreach ($aliases as $alias) {
                                    if (array_key_exists($alias, $entry) && $entry[$alias] !== null && $entry[$alias] !== '') {
                                        $machine[$target] = $entry[$alias];
                                        break;
                                    }
                                }
                            }
                            foreach (['accessReady', 'access_ready', 'sshReady', 'ssh_ready', 'is_ready'] as $key) {
                                if (array_key_exists($key, $entry) && $entry[$key] !== null) {
                                    $accessReady = self::normalizeBoolField($entry[$key]);
                                    break;
                                }
                            }
                            if (!empty($entry['ipAddress']) && (empty($machine['ip_address']) || $machine['ip_address'] === 'Atanmadı')) {
                                $machine['ip_address'] = $entry['ipAddress'];
                            }
                            if (!empty($entry['node']) && empty($machine['node'])) {
                                $machine['node'] = $entry['node'];
                            }
                            break 2;
                        }
                    }
                }
                $lastPage=(int)($list['last_page']??$list['pagination']['last_page']??0);
                if (($lastPage && $page>=$lastPage) || count($entries)<100) break;
            }
        }

        // 4. Diğer durumlarda güvenli default: false
        if ($accessReady === null) {
            $accessReady = false;
        }

        // 5. Uygulama şablonları için hazır olma kapısı (Panel 1.6.x):
        // API uygulama kurulumunun henüz tamamlanmadığını açıkça bildiriyorsa müşteri yönetimi kilitli kalır.
        if ($accessReady && !self::isApplicationReady($machine)) {
            $accessReady = false;
        }

        $machine['access_ready'] = $accessReady;
        $machine['accessReady']  = $accessReady;

        return [
            'success'  => true,
            'data'     => $machine,
            'error'    => null,
            'httpCode' => 200,
        ];
    }

    /**
     * IP adresini sorgulayıp tblhosting'e kaydeder.
     *
     * @param  array  $params
     * @param  int    $serviceId
     * @param  string $machineId
     * @param  int    $maxRetries
     * @param  bool   $autoStart  Sadece ilk kurulum sürecinde durmuş VM'i başlatmak için true geçilir (varsayılan: false)
     * @return bool
     */
    public static function pollAndSaveMachineIp(array $params, $serviceId, $machineId, $maxRetries = 1, $autoStart = false)
    {
        $api = self::makeApi($params);

        for ($i = 0; $i < $maxRetries; $i++) {
            $res = self::getMachineDetailsWithAccessReady($params, $machineId);

            if ($res['success']) {
                $m  = $res['data'] ?? [];
                $ip = (string) ($m['ip_address'] ?? $m['ipAddress'] ?? '');

                if ($autoStart && ($m['status'] ?? '') === 'stopped') {
                    $api->powerAction($machineId, 'start');
                }

                if (!empty($ip) && $ip !== 'Atanmadı' && $ip !== '0.0.0.0') {
                    self::saveServiceIpAddress($serviceId, $ip);
                    return true;
                }
            }

            if ($i < $maxRetries - 1) {
                sleep(1);
            }
        }

        return false;
    }

    /**
     * VMRobot hata kodunu okunabilir mesaja çevirir.
     *
     * @param  string $code
     * @return string
     */
    public static function translateError($code)
    {
        $lang = self::getLangArray();
        $code = (string) $code;

        $map = [
            'console_tls_untrusted' => 'Güvenli konsol bağlantısı doğrulanamadı. Altyapı sunucusunun sertifika zinciri veya erişimi yönetici tarafından kontrol edilmelidir.',
            'pool_exhausted' => 'Kurulum için kullanılabilir IP adresi kalmadı. Destek ekibiyle iletişime geçin.',
            'boot_failed'             => $lang['vmr_error_boot_failed'] ?? 'Sunucu açılış sonrasında hazır olamadı. İşlem geçmişini kontrol edin.',
            'guest_agent_unavailable' => $lang['vmr_error_guest_agent'] ?? 'Sunucunun guest agent servisi hazır değil. Sunucuyu başlatıp açılışın tamamlanmasını bekleyin.',
            'machine_busy'            => $lang['vmr_error_machine_busy'] ?? 'Sunucuda başka bir işlem sürüyor. İşlem bittikten sonra tekrar deneyin.',
            'task_running'            => $lang['vmr_error_machine_busy'] ?? 'Sunucuda başka bir işlem sürüyor. İşlem bittikten sonra tekrar deneyin.',
            'task_failed'             => $lang['vmr_error_task_failed'] ?? 'Altyapı görevi tamamlanamadı. İşlem geçmişini kontrol edin.',
            'machine_not_found'       => 'Sunucu Bulunamadı (machine_not_found): Sanal makine VMRobot panelinde veya Proxmox üzerinde mevcut değil.',
            'template_not_found'      => 'Şablon Bulunamadı (template_not_found): Seçilen işletim sistemi şablonu Proxmox üzerinde bulunamadı.',
            'connection_not_found'    => 'Bağlantı Bulunamadı: Seçilen Proxmox bağlantısı mevcut değil.',
            'node_not_found'          => 'Node Bulunamadı: Hedef Proxmox node bulunamadı.',
            'storage_not_found'       => 'Depolama Alanı Bulunamadı: Hedef Proxmox disk depolama alanı bulunamadı.',
            'ip_pool_exhausted'       => 'IP Havuzu Dolu: VMRobot IP havuzunda boş IP adresi kalmadı.',
            'insufficient_resources'   => 'Yetersiz Kaynak: Proxmox üzerinde yeterli RAM/Disk veya CPU alanı yok.',
            'unauthenticated'         => 'Kimlik Doğrulama Hatası (401): API anahtarı geçersiz veya yetkisiz.',
            'validation_failed'       => 'Doğrulama Hatası (422): Gönderilen parametrelerden biri geçersiz.',
            'not_found'               => 'Bulunamadı (404): İstenen sunucu veya kayıt bulunamadı.',
            'request_failed'          => 'İşlem Başarısız: Merkez tarafından işlem tamamlanamadı.',
            'connection_failed'       => 'Bağlantı Hatası: Proxmox sunucusuna ulaşılamadı.',
            'module_disabled'         => 'Modül Devre Dışı: Gerekli VMRobot modülü kapalı.',
            'license_blocked'         => 'Lisans Hatası: VMRobot lisansı süresi dolmuş veya askıda.',
            'license_expired'         => 'Lisans Süresi Dolmuş: VMRobot lisansı veya ilgili eklentinin süresi dolmuş.',
            'backup_addon_required'   => 'Yedekleme eklentisi bu VMRobot lisansında aktif değil.',
            'backup_addon_expired'    => 'Yedekleme eklentisinin lisans süresi dolmuş.',
            'addon_required'          => 'Bu işlem için gerekli VMRobot eklentisi lisansınızda bulunmuyor.',
            'addon_expired'           => 'İlgili VMRobot eklentisinin süresi dolmuş.',
            'addon_not_owned'         => 'İlgili VMRobot eklentisi hesabınızda tanımlı değil.',
            'forbidden'               => 'Yetki Hatası (403): API anahtarının bu işlem için yetkisi bulunmuyor.',
            'permission_denied'       => 'Yetki Hatası (403): API anahtarının bu işlem için yetkisi bulunmuyor.',
            'insufficient_permissions'=> 'Yetki Hatası (403): API anahtarında gerekli kapsam (scope) tanımlı değil.',
            'insufficient_scope'      => 'Yetki Hatası (403): API anahtarında gerekli kapsam (scope) tanımlı değil.',
            'storage_unavailable'     => 'Yedekleme veya disk depolama hedefine şu anda ulaşılamıyor.',
            'target_unavailable'      => 'Yedekleme depolama hedefine şu anda ulaşılamıyor.',
            'backup_target_unavailable'=> 'Yedekleme depolama hedefine şu anda ulaşılamıyor.',
            'backup_target_not_found' => 'Tanımlı yedekleme hedefi panelde bulunamadı.',
            'storage_full'            => 'Depolama Dolu: Hedef Proxmox depolama alanında yeterli boş alan yok.',
            'storage_capacity_exceeded'=> 'Depolama Kapasitesi Aşıldı: Hedef depolamada yeterli boş alan yok.',
            'insufficient_storage'    => 'Yetersiz Depolama Alanı: Hedef depolamada yeterli boş alan yok.',
            'host_quota_exceeded'     => 'Sunucu Kotası Aşıldı: Hedef Proxmox düğümünde izin verilen kaynak kotası dolu.',
            'node_quota_exceeded'     => 'Node Kotası Aşıldı: Hedef Proxmox düğümünde izin verilen kaynak kotası dolu.',
            'quota_exceeded'          => 'Kota Aşıldı: Hedef kaynak kotası dolu.',
            'resource_limit_exceeded' => 'Kaynak Limiti Aşıldı: İstenen kaynak değerleri izin verilen sınırların üzerinde.',
            'minimum_resources_not_met'=> 'Minimum Kaynak Gereksinimi Karşılanmadı: Seçilen şablon daha yüksek CPU/RAM/Disk gerektiriyor.',
            'node_in_maintenance'     => 'Bakım Modu: Hedef Proxmox düğümü bakım modunda olduğu için kurulum başlatılamadı.',
            'node_unavailable'        => 'Node Erişilemiyor: Hedef Proxmox düğümü şu anda kullanılabilir değil.',
            'no_eligible_node'        => 'Uygun Node Bulunamadı: Havuzda kurulum için uygun/müsait düğüm kalmadı.',
            'pool_not_found'          => 'Kaynak Havuzu Bulunamadı: Ürün üzerinde tanımlı havuz panelde mevcut değil.',
            'resource_pool_not_found' => 'Kaynak Havuzu Bulunamadı: Ürün üzerinde tanımlı havuz panelde mevcut değil.',
            'pool_disabled'           => 'Kaynak Havuzu Devre Dışı: Tanımlı kaynak havuzu şu anda kapalı.',
            'plan_not_found'          => 'Hazır Plan Bulunamadı: Ürün üzerinde tanımlı VMRobot planı panelde mevcut değil.',
            'plan_disabled'           => 'Hazır Plan Devre Dışı: Seçilen VMRobot planı şu anda kapalı.',
            'template_not_ready'      => 'Şablon Hazır Değil: Seçilen şablon henüz indirilmemiş veya eşitlemesi tamamlanmamış.',
            'template_unavailable'    => 'Şablon Kullanılamıyor: Seçilen şablon şu anda kurulum için uygun değil.',
            'template_incompatible'   => 'Uyumsuz Şablon: Seçilen şablon bu bağlantı veya kaynak profiliyle uyumlu değil.',
            'duplicate_name'          => 'İsim Çakışması: Aynı sunucu adı panelde zaten kullanılıyor.',
            'rate_limited'            => 'İstek Limiti (429): Çok fazla istek gönderildi, lütfen bekleyin.',
            'invalid_json'            => 'VMRobot API geçersiz yanıt döndürdü (JSON parse hatası).',
        ];

        return $map[$code] ?? ('VMRobot Hatası: ' . $code);
    }

    /**
     * OS Logo ve İsim Tespit Yardımcısı
     *
     * @param  string $rawName
     * @return array  ['name' => string, 'icon' => string, 'image' => string]
     */
    public static function detectOsDetails($rawName)
    {
        $name = trim((string)$rawName);
        $lower = strtolower($name);
        $logo = self::templateLogo($name);
        if ($logo !== '') return ['name'=>$name, 'icon'=>'solar:laptop-minimalistic-bold-duotone', 'image'=>$logo];


        if (empty($name) || $name === 'Linux OS' || $name === 'Template') {
            return [
                'name'  => 'Linux OS',
                'icon'  => 'solar:laptop-minimalistic-bold-duotone',
                'image' => '',
            ];
        }

        if (strpos($lower, 'alma') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:almalinux-icon',
                'image' => '',
            ];
        }
        if (strpos($lower, 'centos') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:centos-icon',
                'image' => '',
            ];
        }
        if (strpos($lower, 'debian') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:debian',
                'image' => '',
            ];
        }
        if (strpos($lower, 'rocky') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:rocky-linux-icon',
                'image' => '',
            ];
        }
        if (strpos($lower, 'ubuntu') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:ubuntu',
                'image' => '',
            ];
        }
        if (strpos($lower, 'windows') !== false || strpos($lower, 'win') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:microsoft-windows',
                'image' => '',
            ];
        }
        if (strpos($lower, 'alpine') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:alpine-linux-icon',
                'image' => '',
            ];
        }
        if (strpos($lower, 'arch') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:archlinux',
                'image' => '',
            ];
        }
        if (strpos($lower, 'fedora') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:fedora',
                'image' => '',
            ];
        }
        if (strpos($lower, 'opensuse') !== false || strpos($lower, 'suse') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:opensuse',
                'image' => '',
            ];
        }
        if (strpos($lower, 'freebsd') !== false || strpos($lower, 'bsd') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:freebsd',
                'image' => '',
            ];
        }
        if (strpos($lower, 'cloudlinux') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:cloudlinux',
                'image' => '',
            ];
        }
        if (strpos($lower, 'oracle') !== false) {
            return [
                'name'  => $name,
                'icon'  => 'logos:oracle',
                'image' => '',
            ];
        }

        return [
            'name'  => $name,
            'icon'  => 'solar:laptop-minimalistic-bold-duotone',
            'image' => '',
        ];
    }

    /**
     * Servise ait güncel İşletim Sistemi bilgilerini (İsim ve İkon) dinamik olarak çözer.
     *
     * @param  array $params
     * @param  array $machine
     * @return array ['name' => string, 'icon' => string]
     */
    public static function resolveMachineOsDetails(array $params, array $machine = [])
    {
        $rawOsName = '';
        $tplId     = '';
        $serviceId = (int) ($params['serviceid'] ?? 0);

        // 1. $machine dizisinde doğrudan isim kontrolü (API getMachine yanıtı)
        if (!empty($machine['template_name'])) {
            $rawOsName = (string) $machine['template_name'];
        } elseif (!empty($machine['templateName'])) {
            $rawOsName = (string) $machine['templateName'];
        } elseif (!empty($machine['template']['name'])) {
            $rawOsName = (string) $machine['template']['name'];
        } elseif (!empty($machine['os_name'])) {
            $rawOsName = (string) $machine['os_name'];
        } elseif (!empty($machine['osName'])) {
            $rawOsName = (string) $machine['osName'];
        } elseif (!empty($machine['os']) && is_string($machine['os']) && strlen($machine['os']) < 50) {
            $rawOsName = (string) $machine['os'];
        }

        // 2. $machine dizisinde template UUID kontrolü
        if (empty($rawOsName)) {
            $tplId = $machine['template_id'] ?? $machine['templateId'] ?? ($machine['template']['id'] ?? (is_string($machine['template'] ?? null) && preg_match('/^[a-f0-9\-]{36}$/i', $machine['template']) ? $machine['template'] : ''));
        }

        // 3. Veritabanından (tblhosting.notes ve tblcustomfieldsvalues) saklanan güncel şablon kontrolü
        if (empty($rawOsName) && $serviceId && class_exists('\WHMCS\Database\Capsule')) {
            try {
                $hosting = Capsule::table('tblhosting')->where('id', $serviceId)->first();
                if ($hosting && !empty($hosting->notes) && preg_match('/\[VMR_TEMPLATE:(.*?)\]/i', $hosting->notes, $matches)) {
                    $savedInNotes = trim($matches[1]);
                    if (!empty($savedInNotes)) {
                        if (preg_match('/^[a-f0-9\-]{36}$/i', $savedInNotes)) {
                            $tplId = $savedInNotes;
                        } else {
                            $rawOsName = $savedInNotes;
                        }
                    }
                }

                if (empty($rawOsName) && empty($tplId)) {
                    $savedTpl = Capsule::table('tblcustomfieldsvalues')
                        ->join('tblcustomfields', 'tblcustomfields.id', '=', 'tblcustomfieldsvalues.fieldid')
                        ->where('tblcustomfieldsvalues.relid', $serviceId)
                        ->whereIn('tblcustomfields.fieldname', ['vmrobot_template', 'os_template', 'template'])
                        ->value('tblcustomfieldsvalues.value');

                    if (!empty($savedTpl)) {
                        if (preg_match('/^[a-f0-9\-]{36}$/i', trim($savedTpl))) {
                            $tplId = trim($savedTpl);
                        } else {
                            $rawOsName = trim($savedTpl);
                        }
                    }
                }
            } catch (\Throwable $t) {}
        }

        $cfg = self::resolveParams($params);

        // 4. Eğer template UUID biliniyorsa API'den şablon listesini çekip adını eşleştir
        if (empty($rawOsName) && !empty($tplId)) {
            try {
                $connId = self::resolveConnectionUuid($params, $cfg['connection_id']);
                if (!empty($connId)) {
                    $api = self::makeApi($params);
                    $tplRes = $api->getTemplates($connId, true);
                    if ($tplRes['success'] && is_array($tplRes['data'])) {
                        foreach ($tplRes['data'] as $t) {
                            if (($t['id'] ?? '') === $tplId) {
                                $rawOsName = $t['name'] ?? '';
                                break;
                            }
                        }
                    }
                }
            } catch (\Throwable $t) {}
        }

        // 5. WHMCS Sipariş / Ürün ayarlarındaki şablon kontrolü ($cfg)
        if (empty($rawOsName)) {
            $cfgTpl = trim((string)($cfg['template_id'] ?? ''));
            if (!empty($cfgTpl)) {
                if (preg_match('/^[a-f0-9\-]{36}$/i', $cfgTpl)) {
                    $tplId = $cfgTpl;
                    try {
                        $connId = self::resolveConnectionUuid($params, $cfg['connection_id']);
                        if (!empty($connId)) {
                            $api = self::makeApi($params);
                            $tplRes = $api->getTemplates($connId, true);
                            if ($tplRes['success'] && is_array($tplRes['data'])) {
                                foreach ($tplRes['data'] as $t) {
                                    if (($t['id'] ?? '') === $tplId) {
                                        $rawOsName = $t['name'] ?? '';
                                        break;
                                    }
                                }
                            }
                        }
                    } catch (\Throwable $t) {}
                } else {
                    $rawOsName = $cfgTpl;
                }
            }
        }

        // 6. Hiçbir şey bulunamazsa API'den ilk mevcut şablonun adını al
        if (empty($rawOsName)) {
            try {
                $connId = self::resolveConnectionUuid($params, $cfg['connection_id']);
                if (!empty($connId)) {
                    $api = self::makeApi($params);
                    $tplRes = $api->getTemplates($connId, true);
                    if ($tplRes['success'] && !empty($tplRes['data'][0]['name'])) {
                        $rawOsName = $tplRes['data'][0]['name'];
                    }
                }
            } catch (\Throwable $t) {}
        }

        if (preg_match('/^(?:vmrobot-)?app-([a-z0-9_-]+)$/i',$rawOsName,$app)) {
            $labels=['docker'=>'Docker','wordpress'=>'WordPress','wp'=>'WordPress','cpanel'=>'cPanel','plesk'=>'Plesk','aapanel'=>'aaPanel','nodejs'=>'Node.js','node'=>'Node.js','n8n'=>'n8n','mysql'=>'MySQL','mongodb'=>'MongoDB','postgresql'=>'PostgreSQL','redis'=>'Redis','cloudpanel'=>'CloudPanel','cyberpanel'=>'CyberPanel','directadmin'=>'DirectAdmin','ispmanager'=>'ISPmanager','ispconfig'=>'ISPConfig','fastpanel'=>'FastPanel','grafana'=>'Grafana','pterodactyl'=>'Pterodactyl','portainer'=>'Portainer','gitlab'=>'GitLab','nextcloud'=>'Nextcloud','mailcow'=>'Mailcow','wireguard'=>'WireGuard','openvpn'=>'OpenVPN','teamspeak'=>'TeamSpeak','nginx'=>'Nginx','uptimekuma'=>'Uptime Kuma'];
            $key=str_replace(['-','_'],'',strtolower($app[1]));
            $rawOsName=$labels[$key]??ucwords(str_replace(['-','_'],' ',$app[1]));
        }
        return self::detectOsDetails($rawOsName);
    }

    /**
     * Servise ait işletim sistemi şablon bilgisini DB custom field'ına ve notlarına kaydeder.
     *
     * @param  int    $serviceId
     * @param  string $templateIdOrName
     * @param  string $templateName
     * @return void
     */
    public static function saveServiceTemplate($serviceId, $templateIdOrName, $templateName = '')
    {
        $serviceId = (int) $serviceId;
        $valToSave = !empty($templateName) ? trim((string)$templateName) : trim((string) $templateIdOrName);
        if (!$serviceId || empty($valToSave) || !class_exists('\WHMCS\Database\Capsule')) {
            return;
        }

        try {
            $hosting = Capsule::table('tblhosting')->where('id', $serviceId)->first();
            if ($hosting) {
                // tblhosting notes içine de yazalım ki custom field gecikse bile garanti olsun
                $existingNotes = (string) ($hosting->notes ?? '');
                $cleanNotes = preg_replace('/\[VMR_TEMPLATE:.*?\]/i', '', $existingNotes);
                $newNotes = trim($cleanNotes . ' [VMR_TEMPLATE:' . $valToSave . ']');
                Capsule::table('tblhosting')->where('id', $serviceId)->update(['notes' => $newNotes]);

                $cf = Capsule::table('tblcustomfields')
                    ->where('relid', $hosting->packageid)
                    ->whereIn('fieldname', ['vmrobot_template', 'os_template'])
                    ->where('type', 'product')
                    ->first();

                if (!$cf) {
                    $cfId = Capsule::table('tblcustomfields')->insertGetId([
                        'type'        => 'product',
                        'relid'       => $hosting->packageid,
                        'fieldname'   => 'vmrobot_template',
                        'fieldtype'   => 'text',
                        'description' => 'VMRobot İşletim Sistemi Şablonu (Otomatik)',
                        'adminonly'   => 'on',
                        'required'    => '',
                        'showorder'   => '',
                        'showinvoice' => '',
                        'sortorder'   => 98,
                    ]);
                } else {
                    $cfId = $cf->id;
                }

                if ($cfId) {
                    Capsule::table('tblcustomfieldsvalues')
                        ->updateOrInsert(
                            ['fieldid' => $cfId, 'relid' => $serviceId],
                            ['value' => $valToSave]
                        );
                }
            }
        } catch (\Throwable $t) {}
    }

    /**
     * Aktif WHMCS dilini tespit eder ('turkish' veya 'english' vb.)
     *
     * @return string
     */
    public static function getActiveLanguage(): string
    {
        $rawLang = '';
        if (!empty($_GET['language'])) {
            $rawLang = (string)$_GET['language'];
        } elseif (!empty($_SESSION['Language'])) {
            $rawLang = (string)$_SESSION['Language'];
        } elseif (!empty($_SESSION['adminlang'])) {
            $rawLang = (string)$_SESSION['adminlang'];
        } elseif (!empty($_COOKIE['WHMCSLanguage'])) {
            $rawLang = (string)$_COOKIE['WHMCSLanguage'];
        } elseif (class_exists('\WHMCS\Config\Setting')) {
            try {
                $rawLang = (string)\WHMCS\Config\Setting::getValue('Language');
            } catch (\Throwable $t) {}
        }

        $cleanLang = preg_replace('/[^a-zA-Z0-9_\-]/', '', $rawLang);
        $cleanLang = strtolower(strtr($cleanLang, [
            'İ' => 'i', 'I' => 'i', 'ı' => 'i', 'Ş' => 's', 'ş' => 's',
            'Ğ' => 'g', 'ğ' => 'g', 'Ü' => 'u', 'ü' => 'u', 'Ö' => 'o', 'ö' => 'o', 'Ç' => 'c', 'ç' => 'c'
        ]));

        if (in_array($cleanLang, ['turkish', 'turkce', 'tr', 'tr_tr'])) {
            return 'turkish';
        } elseif (in_array($cleanLang, ['english', 'en', 'en_us', 'en_gb'])) {
            return 'english';
        }
        return !empty($cleanLang) ? $cleanLang : 'turkish';
    }

    /**
     * Aktif dil dosyasını yükler ve dizi olarak döner.
     *
     * @return array
     */
    public static function getLangArray()
    {
        static $langCache = null;
        if ($langCache !== null) {
            return $langCache;
        }

        $_LANG = [];

        // 1. Türkçe varsayılanları yükle
        $trFile = dirname(__DIR__) . '/lang/turkish.php';
        if (file_exists($trFile)) {
            include $trFile;
        }

        // 2. Aktif dil tespiti
        $activeLang = self::getActiveLanguage();

        // 3. Seçili dil dosyası varsa üzerine yükle
        if ($activeLang !== 'turkish') {
            $langFile = dirname(__DIR__) . '/lang/' . $activeLang . '.php';
            if (file_exists($langFile)) {
                include $langFile;
            } else {
                $enFile = dirname(__DIR__) . '/lang/english.php';
                if (file_exists($enFile)) {
                    include $enFile;
                }
            }
        }

        $langCache = $_LANG;
        return $langCache;
    }

    /**
     * Tarih ve saat bilgisini yerel saat dilimine (Europe/Istanbul veya WHMCS ayarı) dönüştürür.
     *
     * @param  mixed $rawDate
     * @return string
     */
    public static function formatDateTime($rawDate): string
    {
        if (empty($rawDate)) {
            $rawDate = time();
        }

        try {
            $targetTzName = 'Europe/Istanbul';
            if (class_exists('\\WHMCS\\Config\\Setting')) {
                try {
                    $settingTz = (string)\WHMCS\Config\Setting::getValue('Timezone');
                    if (!empty($settingTz)) {
                        $targetTzName = $settingTz;
                    }
                } catch (\Throwable $_) {}
            }
            $targetTz = new \DateTimeZone($targetTzName);

            if (is_numeric($rawDate)) {
                $dt = new \DateTime('@' . (int)$rawDate);
                $dt->setTimezone($targetTz);
                return $dt->format('d.m.Y H:i');
            }

            $rawStr = trim((string)$rawDate);
            if (strpos($rawStr, 'T') !== false || strpos($rawStr, 'Z') !== false || strpos($rawStr, '+') !== false) {
                $dt = new \DateTime($rawStr);
                $dt->setTimezone($targetTz);
                return $dt->format('d.m.Y H:i');
            }

            // Veritabanı ve API zaman damgaları UTC olarak saklandığı için UTC'den yerel saate dönüştür
            $utcTz = new \DateTimeZone('UTC');
            $dt = \DateTime::createFromFormat('Y-m-d H:i:s', $rawStr, $utcTz);
            if (!$dt) {
                $dt = new \DateTime($rawStr, $utcTz);
            }
            $dt->setTimezone($targetTz);
            return $dt->format('d.m.Y H:i');
        } catch (\Throwable $t) {
            $time = is_numeric($rawDate) ? (int)$rawDate : strtotime((string)$rawDate);
            return $time ? date('d.m.Y H:i', $time) : (string)$rawDate;
        }
    }

    /**
     * WHMCS CSRF token doğrulamasını gerçekleştirir.
     *
     * @return bool
     */
    public static function validateCsrfToken()
    {
        if (function_exists('check_token')) {
            try {
                check_token();
                return true;
            } catch (\Throwable $t) {
                return false;
            }
        }

        $submittedToken = $_POST['token'] ?? $_REQUEST['token'] ?? '';
        $sessionToken   = $_SESSION['token'] ?? '';

        if (!empty($sessionToken) && !empty($submittedToken)) {
            return hash_equals((string)$sessionToken, (string)$submittedToken);
        }

        return false;
    }

    /**
     * Formlar için aktif CSRF token değerini döner.
     *
     * @return string
     */
    public static function getCsrfToken()
    {
        if (function_exists('generate_token')) {
            return (string) generate_token('plain');
        }
        return (string) ($_SESSION['token'] ?? '');
    }

    /**
     * Bir değeri güvenli boolean'a normalize eder.
     *
     * PHP'de !empty("false") = true olduğundan, VMRobot API'nin
     * döndürdüğü her tipte boolean-benzeri değeri doğru şekilde işler.
     *
     * | Değer       | Sonuç |
     * |-------------|-------|
     * | true        | true  |
     * | false       | false |
     * | 1 / "1"     | true  |
     * | 0 / "0"     | false |
     * | "true"      | true  |
     * | "false"     | false |
     * | "yes"/"on"  | true  |
     * | null / ""   | false |
     *
     * @param  mixed $value
     * @return bool
     */
    public static function normalizeBoolField($value): bool
    {
        if ($value === null)  return false;
        if (is_bool($value)) return $value;
        if (is_int($value))  return $value !== 0;
        $str = strtolower(trim((string) $value));
        return in_array($str, ['true', '1', 'yes', 'on'], true);
    }

    /**
     * Aktivite log öğesini UI için biçimlendirir ve zenginleştirir.
     *
     * @param  array  $log
     * @return array
     */
    public static function formatActivityLogItem(array $log): array
    {
        $rawAction = strtolower(trim((string)($log['action'] ?? $log['event'] ?? $log['name'] ?? 'general.action')));
        $activeLang = self::getActiveLanguage();
        $isTr = true;

        // 1. İsimlendirme, İkon ve Çift Dilli Açıklama Eşleştirmesi
        $actionMap = [
            'provision_ready' => [
                'label_en' => 'Server Provisioned',
                'label_tr' => 'Sunucu Kurulumu',
                'icon'     => 'solar:shield-check-bold-duotone',
                'color'    => '#10B981',
                'desc_en'  => 'Virtual server setup completed and activated.',
                'desc_tr'  => 'Sanal sunucu kurulumu tamamlandı ve aktif edildi.'
            ],
            'power_start' => [
                'label_en' => 'Machine Started',
                'label_tr' => 'Sunucu Başlatıldı',
                'icon'     => 'solar:play-circle-bold-duotone',
                'color'    => '#10B981',
                'desc_en'  => 'Sent start command to server.',
                'desc_tr'  => 'Sunucuya başlatma komutu iletildi.'
            ],
            'power_stop' => [
                'label_en' => 'Machine Stopped',
                'label_tr' => 'Sunucu Durduruldu',
                'icon'     => 'solar:stop-circle-bold-duotone',
                'color'    => '#EF4444',
                'desc_en'  => 'Sent stop command to server.',
                'desc_tr'  => 'Sunucuya durdurma komutu iletildi.'
            ],
            'power_shutdown' => [
                'label_en' => 'Machine Shutdown',
                'label_tr' => 'Sunucu Kapatıldı',
                'icon'     => 'solar:power-bold-duotone',
                'color'    => '#64748B',
                'desc_en'  => 'Sent shutdown command to server.',
                'desc_tr'  => 'Sunucuya güvenli kapatma komutu iletildi.'
            ],
            'power_reboot' => [
                'label_en' => 'Machine Restarted',
                'label_tr' => 'Sunucu Yeniden Başlatıldı',
                'icon'     => 'solar:restart-bold-duotone',
                'color'    => '#F59E0B',
                'desc_en'  => 'Sent reboot command to server.',
                'desc_tr'  => 'Sunucuya yeniden başlatma komutu iletildi.'
            ],
            'reinstall' => [
                'label_en' => 'OS Reinstalled',
                'label_tr' => 'İşletim Sistemi Yeniden Kuruldu',
                'icon'     => 'solar:refresh-circle-bold-duotone',
                'color'    => '#6366F1',
                'desc_en'  => 'Operating system reinstallation initiated.',
                'desc_tr'  => 'İşletim sistemi yeniden kurulum işlemi başlatıldı.'
            ],
            'change_password' => [
                'label_en' => 'Password Changed',
                'label_tr' => 'Root Parolası Değiştirildi',
                'icon'     => 'solar:key-bold-duotone',
                'color'    => '#8B5CF6',
                'desc_en'  => 'Root access password updated.',
                'desc_tr'  => 'Root erişim parolası güncellendi.'
            ],
            'create_snapshot' => [
                'label_en' => 'Snapshot Created',
                'label_tr' => 'Snapshot Alındı',
                'icon'     => 'solar:camera-bold-duotone',
                'color'    => '#3B82F6',
                'desc_en'  => 'System snapshot created.',
                'desc_tr'  => 'Anlık sistem görüntüsü (Snapshot) alındı.'
            ],
            'rollback_snapshot' => [
                'label_en' => 'Snapshot Restored',
                'label_tr' => 'Snapshot Geri Yüklendi',
                'icon'     => 'solar:history-bold-duotone',
                'color'    => '#F59E0B',
                'desc_en'  => 'Server restored to snapshot.',
                'desc_tr'  => 'Sunucu anlık görüntüye geri döndürüldü.'
            ],
            'delete_snapshot' => [
                'label_en' => 'Snapshot Deleted',
                'label_tr' => 'Snapshot Silindi',
                'icon'     => 'solar:trash-bin-trash-bold-duotone',
                'color'    => '#EF4444',
                'desc_en'  => 'Snapshot deleted.',
                'desc_tr'  => 'Anlık sistem görüntüsü silindi.'
            ],
            'create_backup' => [
                'label_en' => 'Backup Created',
                'label_tr' => 'Yedek Alındı',
                'icon'     => 'solar:database-bold-duotone',
                'color'    => '#6366F1',
                'desc_en'  => 'System backup creation initiated.',
                'desc_tr'  => 'Sistem yedeği alma işlemi başlatıldı.'
            ],
            'restore_backup' => [
                'label_en' => 'Backup Restored',
                'label_tr' => 'Yedek Geri Yüklendi',
                'icon'     => 'solar:restart-bold-duotone',
                'color'    => '#F59E0B',
                'desc_en'  => 'System backup restored.',
                'desc_tr'  => 'Sistem yedeği geri yüklendi.'
            ],
            'delete_backup' => [
                'label_en' => 'Backup Deleted',
                'label_tr' => 'Yedek Silindi',
                'icon'     => 'solar:trash-bin-trash-bold-duotone',
                'color'    => '#EF4444',
                'desc_en'  => 'System backup deleted.',
                'desc_tr'  => 'Sistem yedek kaydı silindi.'
            ],
            'run_backup_schedule' => [
                'label_en' => 'Backup Schedule Triggered',
                'label_tr' => 'Yedekleme Zamanlayıcısı Çalıştırıldı',
                'icon'     => 'solar:clock-circle-bold-duotone',
                'color'    => '#10B981',
                'desc_en'  => 'Automated backup schedule executed.',
                'desc_tr'  => 'Otomatik yedekleme zamanlayıcısı çalıştırıldı.'
            ],
            'update_rdns' => [
                'label_en' => 'rDNS PTR Updated',
                'label_tr' => 'rDNS PTR Güncellendi',
                'icon'     => 'solar:global-bold-duotone',
                'color'    => '#06B6D4',
                'desc_en'  => 'Reverse DNS (PTR) record updated.',
                'desc_tr'  => 'Reverse DNS (PTR) kaydı güncellendi.'
            ],
            'machine.deleted' => [
                'label_en' => 'Machine Deleted',
                'label_tr' => 'Sunucu Silindi',
                'icon'     => 'solar:trash-bin-trash-bold-duotone',
                'color'    => '#EF4444',
                'desc_en'  => 'Virtual server deleted.',
                'desc_tr'  => 'Sanal sunucu silindi.'
            ],
            'machine.created' => [
                'label_en' => 'Machine Created',
                'label_tr' => 'Sunucu Oluşturuldu',
                'icon'     => 'solar:add-circle-bold-duotone',
                'color'    => '#10B981',
                'desc_en'  => 'Virtual server created.',
                'desc_tr'  => 'Sanal sunucu oluşturuldu.'
            ],
            'machine.started'           => ['alias' => 'power_start'],
            'machine.stopped'           => ['alias' => 'power_stop'],
            'machine.rebooted'          => ['alias' => 'power_reboot'],
            'machine.shutdown'          => ['alias' => 'power_shutdown'],
            'machine.reinstalled'       => ['alias' => 'reinstall'],
            'machine.password_changed'  => ['alias' => 'change_password'],
            'machine.snapshot_created'  => ['alias' => 'create_snapshot'],
            'machine.snapshot_deleted'  => ['alias' => 'delete_snapshot'],
            'machine.snapshot_restored' => ['alias' => 'rollback_snapshot'],
            'snapshot.created'          => ['alias' => 'create_snapshot'],
            'snapshot.deleted'          => ['alias' => 'delete_snapshot'],
            'snapshot.restored'         => ['alias' => 'rollback_snapshot'],
            'machine.backup_created'    => ['alias' => 'create_backup'],
            'machine.backup_restored'   => ['alias' => 'restore_backup'],
            'machine.backup_deleted'    => ['alias' => 'delete_backup'],
            'backup.created'            => ['alias' => 'create_backup'],
            'backup.restored'           => ['alias' => 'restore_backup'],
            'backup.deleted'            => ['alias' => 'delete_backup'],
            'rdns.updated'              => ['alias' => 'update_rdns'],
            'machine.rdns_updated'      => ['alias' => 'update_rdns'],
            'user.login'                => [
                'label_en' => 'User Login',
                'label_tr' => 'Kullanıcı Girişi',
                'icon'     => 'solar:user-bold-duotone',
                'color'    => '#3B82F6',
                'desc_en'  => 'User logged in.',
                'desc_tr'  => 'Kullanıcı oturum açtı.'
            ],
        ];

        $actionKey = $rawAction;
        if (isset($actionMap[$actionKey]['alias'])) {
            $actionKey = $actionMap[$actionKey]['alias'];
        }

        $matched = $actionMap[$actionKey] ?? null;
        if ($matched) {
            $actionLabel = $isTr ? ($matched['label_tr'] ?? $matched['label_en']) : ($matched['label_en'] ?? $matched['label_tr']);
            $icon = $matched['icon'];
            $iconColor = $matched['color'];
            $defaultDesc = $isTr ? ($matched['desc_tr'] ?? $matched['desc_en']) : ($matched['desc_en'] ?? $matched['desc_tr']);
        } else {
            $actionLabel = self::translateActionName((string)($log['action'] ?? $rawAction));
            $icon = 'solar:history-bold-duotone';
            $iconColor = '#64748B';
            $defaultDesc = $isTr ? 'İşlem gerçekleştirildi.' : 'Action performed.';
        }

        $desc = $defaultDesc;
        $rawOutcome = strtolower((string)($log['outcome'] ?? $log['outcome'] ?? $log['status'] ?? $log['result'] ?? 'success'));
        if (in_array($rawOutcome, ['failed','error','false','0'], true)) $desc = 'İşlem tamamlanamadı. Ayrıntılar için destek ekibiyle iletişime geçin.';

        // 3. IP Çözümü
        $ip = trim((string)($log['ip'] ?? $log['ip_address'] ?? $log['client_ip'] ?? $log['request_ip'] ?? ''));
        if (empty($ip) || $ip === '-' || $ip === '0.0.0.0') {
            if (!empty($log['properties']['ip'])) {
                $ip = (string)$log['properties']['ip'];
            } elseif (!empty($log['properties']['ip_address'])) {
                $ip = (string)$log['properties']['ip_address'];
            } else {
                $ip = self::getClientIp();
            }
        }

        // 4. Tarih ve Saat Çözümü (Yerel Saat Dilimi Dönüşümü ile)
        $rawDate = $log['created_at'] ?? $log['timestamp'] ?? $log['date'] ?? $log['time'] ?? null;
        $dateStr = self::formatDateTime($rawDate);

        // 5. Durum Çözümü
        $rawStatus = strtolower(trim((string)($log['outcome'] ?? $log['status'] ?? $log['result'] ?? 'success')));
        if (in_array($rawStatus, ['success', 'completed', 'ok', 'true', '1'], true)) {
            $statusBadge = 'success';
            $statusLabel = $isTr ? 'Başarılı' : 'Success';
        } elseif (in_array($rawStatus, ['failed', 'error', 'false', '0'], true)) {
            $statusBadge = 'danger';
            $statusLabel = $isTr ? 'Başarısız' : 'Failed';
        } else {
            $statusBadge = 'warning';
            $statusLabel = $isTr ? 'İşleniyor' : 'Pending';
        }

        return [
            'raw_action'   => $rawAction,
            'action'       => $actionLabel,
            'icon'         => $icon,
            'icon_color'   => $iconColor,
            'description'  => $desc,
            'ip'           => $ip,
            'date'         => $dateStr,
            'status'       => $statusBadge,
            'status_label' => $statusLabel,
        ];
    }

    /**
     * İstemcinin gerçek IP adresini tespit eder.
     *
     * @return string
     */
    public static function getClientIp(): string
    {
        // WHMCS owns trusted-proxy handling; never trust raw forwarded headers here.
        if (is_callable(['\\WHMCS\\Application', 'getInstance'])) {
            try {
                $application = \WHMCS\Application::getInstance();
                if (is_object($application) && is_callable([$application, 'getRemoteIp'])) {
                    $resolved = $application->getRemoteIp();
                    if (is_string($resolved) && filter_var($resolved, FILTER_VALIDATE_IP)) return $resolved;
                }
            } catch (\Throwable $ignored) {}
        }
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
    }

    /**
     * Servise özel aktivite log tablosunun varlığını doğrular/oluşturur.
     *
     * @return void
     */
    public static function ensureActivityLogTable(): void
    {
        static $checked = false;
        if ($checked || !class_exists('\\WHMCS\\Database\\Capsule')) {
            return;
        }
        try {
            if (!Capsule::schema()->hasTable('mod_vmrobot_activity_logs')) {
                Capsule::schema()->create('mod_vmrobot_activity_logs', function ($table) {
                    $table->increments('id');
                    $table->integer('service_id')->default(0)->index();
                    $table->string('machine_id', 128)->default('')->index();
                    $table->string('action', 100);
                    $table->text('description')->nullable();
                    $table->string('ip', 64)->default('');
                    $table->string('status', 30)->default('success');
                    $table->timestamp('created_at')->useCurrent()->index();
                });
            }
            $checked = true;
        } catch (\Throwable $t) {}
    }

    /**
     * Sanal sunucuya / servise özel kullanıcı işlemini loglar.
     *
     * @param  int|string  $serviceId
     * @param  string      $machineId
     * @param  string      $action
     * @param  string      $description
     * @param  string      $status
     * @param  string|null $ip
     * @return void
     */
    public static function logServiceActivity($serviceId, $machineId, string $action, string $description, string $status = 'success', ?string $ip = null): void
    {
        $serviceId = (int)$serviceId;
        $machineId = trim((string)$machineId);
        if (!$serviceId) {
            return;
        }

        self::ensureActivityLogTable();
        if (function_exists('logActivity')) { try { logActivity('VMRobot service #' . $serviceId . ': ' . preg_replace('/[^A-Za-z0-9_.-]/', '', $action) . ' [' . ($status === 'success' ? 'success' : 'failed') . ']'); } catch (\Throwable $ignored) {} }

        if (empty($ip)) {
            $ip = self::getClientIp();
        }

        try {
            if (class_exists('\\WHMCS\\Database\\Capsule')) {
                Capsule::table('mod_vmrobot_activity_logs')->insert([
                    'service_id'  => $serviceId,
                    'machine_id'  => $machineId,
                    'action'      => substr($action, 0, 100),
                    'description' => self::redactEventText($description),
                    'ip'          => $ip,
                    'status'      => $status,
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
                $cutoff = Capsule::table('mod_vmrobot_activity_logs')->where('service_id', $serviceId)->orderBy('id','desc')->offset(999)->value('id');
                if ($cutoff) Capsule::table('mod_vmrobot_activity_logs')->where('service_id', $serviceId)->where('id','<',$cutoff)->delete();
            }
        } catch (\Throwable $t) {}
    }

    /**
     * Sanal sunucuya / servise ait aktivite loglarını getirir.
     *
     * @param  int|string $serviceId
     * @param  string     $machineId
     * @param  int        $limit
     * @return array
     */
    public static function getServiceActivityLogs($serviceId, $machineId, int $limit = 25): array
    {
        $serviceId = (int)$serviceId;
        if (!$serviceId) return [];
        self::ensureActivityLogTable();
        $logs = [];
        if (!class_exists('\\WHMCS\\Database\\Capsule')) return [];
        try {
            $rows = Capsule::table('mod_vmrobot_activity_logs')->where('service_id', $serviceId)->orderBy('id', 'desc')->limit(max(1, min(100, $limit)))->get();
            foreach ($rows as $row) $logs[] = self::formatActivityLogItem(['action' => $row->action, 'description' => $row->description, 'ip' => $row->ip, 'created_at' => $row->created_at, 'status' => $row->status]);
        } catch (\Throwable $e) {}
        return $logs;
    }

    /**
     * VMRobot API'sinden gelen yedek depolama hedeflerini (Backup Targets) güvenli ve eksiksiz ayrıştırır.
     * Google Drive, Hetzner Storage Box, NAS (NFS), Yerel Proxmox Depolama vb. destekler.
     *
     * @param  mixed $raw
     * @return array
     */
    public static function parseBackupTargets($raw): array
    {
        if (empty($raw)) {
            return [];
        }

        $data = $raw;
        if (isset($raw['data']) && (is_array($raw['data']) || is_object($raw['data']))) {
            $data = $raw['data'];
        }

        $rawList = [];
        if (is_array($data)) {
            if (isset($data[0]) && is_array($data[0])) {
                $rawList = $data;
            } elseif (!empty($data['targets']) && is_array($data['targets'])) {
                $rawList = $data['targets'];
            } elseif (!empty($data['entries']) && is_array($data['entries'])) {
                $rawList = $data['entries'];
            } elseif (!empty($data['records']) && is_array($data['records'])) {
                $rawList = $data['records'];
            } elseif (!empty($data['data']) && is_array($data['data'])) {
                $rawList = $data['data'];
            } else {
                $first = reset($data);
                if (is_array($first) && (isset($first['id']) || isset($first['uuid']) || isset($first['name']) || isset($first['storage']))) {
                    $rawList = array_values($data);
                }
            }
        }

        $parsed = [];
        foreach ($rawList as $k => $tgt) {
            if (!is_array($tgt)) continue;

            $id = (string)($tgt['id'] ?? $tgt['target_id'] ?? $tgt['uuid'] ?? $tgt['storage_id'] ?? $tgt['storage'] ?? (is_string($k) ? $k : ''));
            $name = (string)($tgt['label'] ?? $tgt['name'] ?? $tgt['title'] ?? $tgt['storage_name'] ?? $tgt['storage'] ?? 'Depolama');
            $kind = strtolower((string)($tgt['kind'] ?? $tgt['type'] ?? $tgt['target_kind'] ?? $tgt['storage_type'] ?? 'local'));

            // Hetzner Storage Box / Google Drive / NAS NFS / PBS / S3 Normalizasyonu
            if (strpos($kind, 'drive') !== false || strpos($kind, 'gdrive') !== false) {
                $kind = 'gdrive';
            } elseif (strpos($kind, 'hetzner') !== false || strpos($kind, 'smb') !== false || strpos($kind, 'cifs') !== false || strpos($kind, 'box') !== false) {
                $kind = 'hetzner';
            } elseif (strpos($kind, 'nfs') !== false || strpos($kind, 'nas') !== false) {
                $kind = 'nas';
            } elseif (strpos($kind, 's3') !== false || strpos($kind, 'aws') !== false || strpos($kind, 'minio') !== false || strpos($kind, 'wasabi') !== false) {
                $kind = 's3';
            } elseif (strpos($kind, 'pbs') !== false) {
                $kind = 'pbs';
            } else {
                $kind = 'local';
            }

            // Kapasite Bilgisi Ayrıştırma
            $capacity = '-';
            if (!empty($tgt['capacity_human'])) {
                $capacity = (string)$tgt['capacity_human'];
            } elseif (!empty($tgt['total_human'])) {
                $capacity = (string)$tgt['total_human'];
            } elseif (!empty($tgt['size_human'])) {
                $capacity = (string)$tgt['size_human'];
            } elseif (!empty($tgt['total_bytes']) && is_numeric($tgt['total_bytes']) && (float)$tgt['total_bytes'] > 0) {
                $totalGb = round((float)$tgt['total_bytes'] / 1073741824, 1);
                if (!empty($tgt['used_bytes']) && is_numeric($tgt['used_bytes'])) {
                    $usedGb = round((float)$tgt['used_bytes'] / 1073741824, 1);
                    $capacity = $usedGb . ' / ' . $totalGb . ' GB';
                } else {
                    $capacity = $totalGb . ' GB';
                }
            } elseif (!empty($tgt['capacity']) && is_string($tgt['capacity']) && $tgt['capacity'] !== '-') {
                $capacity = (string)$tgt['capacity'];
            } elseif (!empty($tgt['total_space']) && is_string($tgt['total_space'])) {
                $capacity = (string)$tgt['total_space'];
            } elseif (!empty($tgt['size']) && is_string($tgt['size'])) {
                $capacity = (string)$tgt['size'];
            }

            // Durum Bilgisi
            $status = 'active';
            if (isset($tgt['is_healthy'])) {
                $status = !empty($tgt['is_healthy']) ? 'healthy' : 'unhealthy';
            } elseif (!empty($tgt['status'])) {
                $status = (string)$tgt['status'];
            } elseif (isset($tgt['is_active'])) {
                $status = !empty($tgt['is_active']) ? 'active' : 'inactive';
            }

            $parsed[] = [
                'id'       => $id,
                'label'    => $name,
                'kind'     => $kind,
                'status'   => $status,
                'capacity' => $capacity,
            ];
        }

        return $parsed;
    }

    /**
     * VMRobot API'sinden gelen otomatik yedekleme zamanlayıcılarını (Schedules) güvenli ayrıştırır.
     *
     * @param  mixed $raw
     * @return array
     */
    public static function parseBackupSchedules($raw): array
    {
        if (empty($raw)) {
            return [];
        }

        $data = $raw;
        if (isset($raw['data']) && (is_array($raw['data']) || is_object($raw['data']))) {
            $data = $raw['data'];
        }

        $rawList = [];
        if (is_array($data)) {
            if (isset($data[0]) && is_array($data[0])) {
                $rawList = $data;
            } elseif (!empty($data['schedules']) && is_array($data['schedules'])) {
                $rawList = $data['schedules'];
            } elseif (!empty($data['entries']) && is_array($data['entries'])) {
                $rawList = $data['entries'];
            } elseif (!empty($data['records']) && is_array($data['records'])) {
                $rawList = $data['records'];
            } elseif (!empty($data['data']) && is_array($data['data'])) {
                $rawList = $data['data'];
            } else {
                $first = reset($data);
                if (is_array($first) && (isset($first['id']) || isset($first['uuid']) || isset($first['name']))) {
                    $rawList = array_values($data);
                }
            }
        }

        $parsed = [];
        foreach ($rawList as $k => $sch) {
            if (!is_array($sch)) continue;

            $id = (string)($sch['id'] ?? $sch['schedule_id'] ?? $sch['uuid'] ?? (is_string($k) ? $k : ''));
            $name = (string)($sch['name'] ?? $sch['title'] ?? 'Otomatik Yedek');
            $targetLabel = (string)($sch['target_label'] ?? $sch['target_name'] ?? ($sch['target']['name'] ?? ($sch['target']['label'] ?? ($sch['storage'] ?? ($sch['target'] ?? 'Depolama')))));
            $cron = (string)($sch['cron'] ?? $sch['frequency'] ?? $sch['schedule'] ?? '0 0 * * *');

            $nextRun = '-';
            $rawNext = $sch['next_run_at'] ?? $sch['next_run'] ?? $sch['nextExecution'] ?? $sch['next'] ?? null;
            if (!empty($rawNext)) {
                $nextRun = self::formatDateTime($rawNext);
            }

            $status = 'active';
            if (isset($sch['is_active'])) {
                $status = !empty($sch['is_active']) ? 'active' : 'inactive';
            } elseif (!empty($sch['status'])) {
                $status = (string)$sch['status'];
            }

            $parsed[] = [
                'id'           => $id,
                'name'         => $name,
                'target_label' => $targetLabel,
                'cron'         => $cron,
                'next_run_at'  => $nextRun,
                'status'       => $status,
            ];
        }

        return $parsed;
    }

    /**
     * VMRobot API'sinden gelen sunucu yedek kayıtlarını (Backups) güvenli ayrıştırır.
     *
     * @param  mixed $raw
     * @return array
     */
    public static function parseBackupList($raw): array
    {
        if (!is_array($raw)) return [];
        $data = isset($raw['data']) && is_array($raw['data']) ? $raw['data'] : $raw;
        $files = [];
        foreach ($data['groups'] ?? [] as $group) {
            if (!is_array($group)) continue;
            foreach ($group['backups'] ?? [] as $file) {
                if (!is_array($file)) continue;
                $file['target_label'] = $group['label'] ?? $group['storage'] ?? 'Depolama';
                $file['target_id'] = $group['target_id'] ?? $group['targetId'] ?? '';
                $file['target_kind'] = $group['kind'] ?? 'local';
                $files[] = $file;
            }
        }
        if (!isset($data['groups'])) {
            $files = $data['records'] ?? $data['entries'] ?? $data['backups'] ?? (array_is_list($data) ? $data : []);
        }
        $files = array_merge($files, is_array($data['pending'] ?? null) ? $data['pending'] : []);
        $parsed = []; $seen = [];
        foreach ($files as $file) {
            if (!is_array($file)) continue;
            // Public API DTOs use camelCase. A volume name is not a record UUID.
            $id = (string)($file['recordId'] ?? $file['record_id'] ?? $file['id'] ?? '');
            if (!preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/iD', $id)) $id = '';
            $name = (string)($file['filename'] ?? $file['volid'] ?? $file['name'] ?? ($id ?: 'Yedek'));
            $key = $id ?: $name;
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $bytes = (float)($file['sizeBytes'] ?? $file['size_bytes'] ?? $file['size'] ?? 0);
            $size = (string)($file['size_human'] ?? ($bytes > 0 ? round($bytes / 1073741824, 2).' GB' : '-'));
            $date = self::formatDateTime($file['createdAt'] ?? $file['created_at'] ?? $file['finishedAt'] ?? $file['finished_at'] ?? $file['startedAt'] ?? $file['started_at'] ?? $file['date'] ?? $file['ctime'] ?? null);
            $kind = strtolower((string)($file['targetKind'] ?? $file['target_kind'] ?? $file['kind'] ?? 'local'));
            $target = (string)($file['targetLabel'] ?? $file['target_label'] ?? $file['storage'] ?? 'Depolama');
            $status = strtolower((string)($file['status'] ?? 'completed'));
            $parsed[] = ['id'=>$id,'name'=>$name,'filename'=>$name,'target'=>$target,'target_label'=>$target,
                'target_id'=>(string)($file['targetId'] ?? $file['target_id'] ?? ''),'kind'=>$kind,
                'icon'=>str_contains($kind,'gdrive') ? 'solar:cloud-bold-duotone' : 'solar:database-bold-duotone',
                'size'=>$size,'size_bytes'=>$bytes,'date'=>$date,'created_at'=>$date,'status'=>$status,
                'manageable'=>$id !== '' && $status === 'completed',
                'status_label'=>['completed'=>'Tamamlandı','running'=>'Yedekleniyor','uploading'=>'Yükleniyor','failed'=>'Başarısız'][$status] ?? $status];
        }
        return $parsed;
    }

    private static $ownedProvisioningLocks = [];

    private static function serviceLockKey($serviceId): string
    {
        // MySQL named locks are server-wide, including across independent WHMCS databases.
        $database = (string)Capsule::connection()->getDatabaseName();
        if ($database === '') throw new \RuntimeException('Database scope is required for service locking.');
        return 'vmrobot.' . substr(hash('sha256', $database), 0, 40) . '.' . (int)$serviceId;
    }

    public static function isUuid($value): bool
    {
        return is_string($value) && (bool)preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/i', trim($value));
    }

    public static function generateProvisioningName($serviceId): string
    {
        return 'vps-' . (int)$serviceId . '-' . bin2hex(random_bytes(12));
    }

    public static function generatePassword(): string
    {
        return 'Vmr!Aa9-' . bin2hex(random_bytes(16));
    }

    public static function guestUser(array $params,array $machine): string
    {
        foreach (['ci_user','ciUser'] as $key) if (is_string($machine[$key]??null) && preg_match('/^[A-Za-z_][A-Za-z0-9_.-]{0,63}$/D',$machine[$key])) return $machine[$key];
        try {
            $intent=self::getProvisioningIntent((int)($params['serviceid']??0));
            if (in_array($intent['user']??'', ['root','Administrator'],true)) return $intent['user'];
        } catch (\Throwable $e) {}
        $name=(string)($machine['template_name']??$machine['templateName']??$machine['os_name']??'');
        return strtolower((string)($machine['os_family']??$machine['osFamily']??''))==='windows'||stripos($name,'windows')!==false?'Administrator':'root';
    }

    public static function credentialScope(array $params): string
    {
        $credentials = self::getCredentials($params);
        $parts = parse_url($credentials['url']);
        if (!$parts || strtolower($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])) throw new \RuntimeException('A valid HTTPS panel scope is required.');
        $origin = 'https://' . strtolower($parts['host']) . (isset($parts['port']) && (int)$parts['port'] !== 443 ? ':' . (int)$parts['port'] : '');
        $path = preg_replace('#(?:/api/v1)+$#i', '', rtrim($parts['path'] ?? '', '/'));
        return hash('sha256', $origin . $path . "\0" . $credentials['key']);
    }

    private static function ensureProvisioningTable(): void
    {
        if (!class_exists('\\WHMCS\\Database\\Capsule')) throw new \RuntimeException('WHMCS persistence is unavailable.');
        if (!Capsule::schema()->hasTable('mod_vmrobot_provisioning')) {
            try {
                Capsule::schema()->create('mod_vmrobot_provisioning', function ($table) {
                    $table->integer('service_id')->primary();
                    $table->text('intent');
                    $table->timestamp('updated_at')->nullable();
                });
            } catch (\Throwable $e) {
                if (!Capsule::schema()->hasTable('mod_vmrobot_provisioning')) throw $e;
            }
        }
    }

    public static function getProvisioningIntent($serviceId): array
    {
        if (!(int)$serviceId) return [];
        self::ensureProvisioningTable();
        $raw = Capsule::table('mod_vmrobot_provisioning')->where('service_id', (int)$serviceId)->value('intent');
        if ($raw === null || $raw === '') return [];
        $intent = json_decode((string)$raw, true);
        if (!is_array($intent)) throw new \RuntimeException('Persisted provisioning intent is invalid.');
        return $intent;
    }

    public static function saveProvisioningIntent($serviceId, array $intent): void
    {
        $serviceId = (int)$serviceId;
        if (!$serviceId) throw new \RuntimeException('A persistent service is required.');
        foreach (['password', 'ci_password', 'api_key', 'token'] as $secret) if (array_key_exists($secret, $intent)) throw new \RuntimeException('Secrets must not be stored in provisioning intent.');
        self::ensureProvisioningTable();
        $intent = array_replace(self::getProvisioningIntent($serviceId), $intent);
        $json = json_encode($intent, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        Capsule::table('mod_vmrobot_provisioning')->updateOrInsert(['service_id' => $serviceId], ['intent' => $json, 'updated_at' => date('Y-m-d H:i:s')]);
    }

    public static function parseResource($value, string $kind): int
    {
        if (is_int($value) || is_float($value)) $raw = (string)$value;
        elseif (is_string($value)) $raw = trim(explode('|', $value, 2)[0]);
        else throw new \InvalidArgumentException('Invalid resource value.');
        if (!preg_match('/^(\d+(?:\.\d+)?)\s*(cores?|vcpus?|cpus?|[kmgt]i?b)?$/i', $raw, $m)) throw new \InvalidArgumentException('Resource must contain an explicit number and supported unit.');
        $number = (float)$m[1]; $unit = strtolower($m[2] ?? '');
        if ($kind === 'memory') {
            $factors = ['' => 1, 'kb' => 1/1024, 'kib' => 1/1024, 'mb' => 1, 'mib' => 1, 'gb' => 1024, 'gib' => 1024, 'tb' => 1048576, 'tib' => 1048576];
        } elseif ($kind === 'disk') {
            $factors = ['' => 1, 'mb' => 1/1024, 'mib' => 1/1024, 'gb' => 1, 'gib' => 1, 'tb' => 1024, 'tib' => 1024];
        } else $factors = ['' => 1, 'core' => 1, 'cores' => 1, 'cpu' => 1, 'cpus' => 1, 'vcpu' => 1, 'vcpus' => 1];
        if (!isset($factors[$unit])) throw new \InvalidArgumentException('Unsupported resource unit.');
        $result = $number * $factors[$unit];
        if ($result < 0 || $result > 2147483647 || floor($result) !== $result) throw new \InvalidArgumentException('Resource must resolve to a whole number.');
        return (int)$result;
    }

    public static function redactEventText(string $text): string
    {
        $text = preg_replace('/\b(password|passwd|ci_password|token|api[_ -]?key|authorization|ticket)\s*[:=]\s*[^\s,;]+/i', '$1=[redacted]', $text);
        $text = preg_replace('/Bearer\s+[A-Za-z0-9._\-]+/i', 'Bearer [redacted]', $text);
        return substr((string)$text, 0, 2000);
    }

    /**
     * Uygulama şablonunun kurulum/hazırlık durumunu denetler (Panel 1.6.x).
     * Eski paneller bu alanları döndürmediğinde varsayılan olarak true döner (geriye dönük uyumlu).
     */
    public static function isApplicationReady(array $machine): bool
    {
        foreach (['app_ready', 'appReady', 'application_ready', 'applicationReady'] as $key) {
            if (array_key_exists($key, $machine) && $machine[$key] !== null) {
                return self::normalizeBoolField($machine[$key]);
            }
        }
        $nested = is_array($machine['application'] ?? null) ? $machine['application'] : (is_array($machine['app'] ?? null) ? $machine['app'] : null);
        if ($nested !== null) {
            foreach (['ready', 'is_ready', 'isReady'] as $key) {
                if (array_key_exists($key, $nested) && $nested[$key] !== null) {
                    return self::normalizeBoolField($nested[$key]);
                }
            }
            $nestedStatus = strtolower(trim((string)($nested['status'] ?? $nested['state'] ?? '')));
            if (in_array($nestedStatus, ['pending', 'queued', 'installing', 'configuring', 'running_setup', 'provisioning', 'starting', 'failed', 'error'], true)) {
                return false;
            }
        }
        foreach (['application_status', 'applicationStatus', 'app_status', 'appStatus'] as $statusKey) {
            if (!empty($machine[$statusKey]) && is_string($machine[$statusKey])) {
                $st = strtolower(trim($machine[$statusKey]));
                if (in_array($st, ['pending', 'queued', 'installing', 'configuring', 'running_setup', 'provisioning', 'starting', 'failed', 'error'], true)) {
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * Makinenin gerçek erişim yöntemini (SSH / RDP) ve portunu çözer (Panel 1.6.21+).
     * Eski panellerde Linux için SSH :22, Windows için RDP :3389 varsayılanına güvenle geri döner.
     */
    public static function resolveAccessEndpoint(array $machine, array $context = []): array
    {
        $osName = trim((string)($context['os_name'] ?? $machine['template_name'] ?? $machine['templateName'] ?? $machine['os_name'] ?? $machine['osName'] ?? ''));
        $osFamily = strtolower(trim((string)($machine['os_family'] ?? $machine['osFamily'] ?? $machine['guest_os'] ?? $machine['guestOs'] ?? '')));
        $user = trim((string)($context['user'] ?? $machine['ci_user'] ?? $machine['ciUser'] ?? ''));

        $nestedAccess = is_array($machine['access'] ?? null) ? $machine['access'] : [];
        $nestedConn   = is_array($machine['connection'] ?? null) ? $machine['connection'] : [];
        $nestedNet    = is_array($machine['network'] ?? null) ? $machine['network'] : [];
        $nestedTpl    = is_array($machine['template'] ?? null) ? $machine['template'] : [];

        $rawProtocol = '';
        foreach ([
            $machine['access_protocol'] ?? null,
            $machine['accessProtocol'] ?? null,
            $machine['connection_protocol'] ?? null,
            $machine['connectionProtocol'] ?? null,
            $machine['protocol'] ?? null,
            $nestedAccess['protocol'] ?? null,
            $nestedConn['protocol'] ?? null,
            $nestedNet['protocol'] ?? null,
            $nestedTpl['access_protocol'] ?? null,
        ] as $cand) {
            if (is_string($cand) && trim($cand) !== '') {
                $rawProtocol = strtolower(trim($cand));
                break;
            }
        }

        $isWindows = (
            $rawProtocol === 'rdp'
            || str_contains($osFamily, 'win')
            || stripos($osName, 'windows') !== false
            || strcasecmp($user, 'Administrator') === 0
            || (!empty($machine['rdp_port']) || !empty($machine['rdpPort']))
        );
        if ($rawProtocol === 'ssh') {
            $isWindows = false;
        }

        $protocol = $isWindows ? 'RDP' : 'SSH';
        $defaultPort = $isWindows ? 3389 : 22;

        $portCandidates = $isWindows
            ? [
                $machine['rdp_port'] ?? null,
                $machine['rdpPort'] ?? null,
                $machine['access_port'] ?? null,
                $machine['accessPort'] ?? null,
                $machine['connection_port'] ?? null,
                $machine['connectionPort'] ?? null,
                $nestedAccess['rdp_port'] ?? $nestedAccess['port'] ?? null,
                $nestedConn['port'] ?? null,
                $nestedNet['rdp_port'] ?? null,
                $nestedTpl['rdp_port'] ?? $nestedTpl['access_port'] ?? null,
            ]
            : [
                $machine['ssh_port'] ?? null,
                $machine['sshPort'] ?? null,
                $machine['access_port'] ?? null,
                $machine['accessPort'] ?? null,
                $machine['connection_port'] ?? null,
                $machine['connectionPort'] ?? null,
                $nestedAccess['ssh_port'] ?? $nestedAccess['port'] ?? null,
                $nestedConn['port'] ?? null,
                $nestedNet['ssh_port'] ?? null,
                $nestedTpl['ssh_port'] ?? $nestedTpl['access_port'] ?? null,
            ];

        $port = $defaultPort;
        foreach ($portCandidates as $cand) {
            if ($cand === null || $cand === '' || is_bool($cand)) continue;
            if (is_numeric($cand)) {
                $p = (int)$cand;
                if ($p >= 1 && $p <= 65535 && (string)$p === trim((string)$cand)) {
                    $port = $p;
                    break;
                }
            }
        }

        if ($user === '') {
            $user = $isWindows ? 'Administrator' : 'root';
        }
        $ip = trim((string)($context['ip'] ?? $machine['ip_address'] ?? $machine['ipAddress'] ?? ''));
        $validIp = ($ip !== '' && $ip !== '-' && $ip !== 'Atanmadı' && $ip !== '0.0.0.0');
        $isCustomPort = ($port !== $defaultPort);

        $connectHint = '';
        if ($validIp) {
            if ($isWindows) {
                $connectHint = $isCustomPort ? ($ip . ':' . $port) : $ip;
            } else {
                $connectHint = $isCustomPort
                    ? ('ssh ' . $user . '@' . $ip . ' -p ' . $port)
                    : ('ssh ' . $user . '@' . $ip);
            }
        }

        return [
            'protocol'       => $protocol,
            'port'           => $port,
            'default_port'   => $defaultPort,
            'is_custom_port' => $isCustomPort,
            'is_windows'     => $isWindows,
            'user'           => $user,
            'connect_hint'   => $connectHint,
        ];
    }

    /**
     * Hazır uygulama şablonları için API'den dönen güvenli HTTP/HTTPS erişim adresini ayrıştırır.
     */
    public static function resolveAppAccessInfo(array $machine): ?array
    {
        $nested = is_array($machine['application'] ?? null) ? $machine['application'] : (is_array($machine['app'] ?? null) ? $machine['app'] : []);
        $rawUrl = '';
        foreach ([
            $machine['app_url'] ?? null,
            $machine['appUrl'] ?? null,
            $machine['application_url'] ?? null,
            $machine['applicationUrl'] ?? null,
            $machine['access_url'] ?? null,
            $machine['accessUrl'] ?? null,
            $nested['url'] ?? null,
            $nested['access_url'] ?? null,
        ] as $cand) {
            if (is_string($cand) && trim($cand) !== '') {
                $rawUrl = trim($cand);
                break;
            }
        }
        if ($rawUrl === '' || preg_match('/[\x00-\x20\x7f"\'<>]/', $rawUrl)) {
            return null;
        }
        $parts = parse_url($rawUrl);
        if (!$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || empty($parts['host'])) {
            return null;
        }
        $label = trim((string)($nested['name'] ?? $machine['application_name'] ?? $machine['applicationName'] ?? 'Uygulama Paneli'));
        $port = isset($parts['port']) ? (int)$parts['port'] : (strtolower($parts['scheme']) === 'https' ? 443 : 80);
        return [
            'url'   => $rawUrl,
            'label' => $label !== '' ? substr($label, 0, 80) : 'Uygulama Paneli',
            'port'  => $port,
        ];
    }

    /**
     * Panel /license yanıtından yedekleme eklentisi sahiplik ve süre bilgisini çıkarır (Panel 1.6.23–24+).
     * Eski lisanslara tanınan süresiz (unlimited/lifetime) hakları asla süresi dolmuş olarak işaretlemez.
     */
    public static function extractBackupLicenseSummary(?array $licenseResponse): array
    {
        if (!is_array($licenseResponse) || empty($licenseResponse['success']) || !is_array($licenseResponse['data'] ?? null)) {
            return ['known' => false, 'state' => 'unknown', 'unlimited' => false, 'expires_at' => null];
        }
        $data = $licenseResponse['data'];
        $addon = null;
        foreach ([
            $data['addons']['backup'] ?? null,
            $data['addons']['backups'] ?? null,
            $data['entitlements']['backup'] ?? null,
            $data['entitlements']['backups'] ?? null,
            $data['features']['backup'] ?? null,
            $data['backup_addon'] ?? null,
            $data['backupAddon'] ?? null,
        ] as $cand) {
            if (is_array($cand)) {
                $addon = $cand;
                break;
            }
        }

        if ($addon === null && (array_key_exists('has_backup_addon', $data) || array_key_exists('backup_enabled', $data) || array_key_exists('backup_addon_status', $data))) {
            $addon = [
                'owned'      => $data['has_backup_addon'] ?? $data['backup_enabled'] ?? null,
                'active'     => $data['backup_addon_active'] ?? $data['backup_enabled'] ?? null,
                'status'     => $data['backup_addon_status'] ?? null,
                'unlimited'  => $data['backup_addon_unlimited'] ?? $data['backup_unlimited'] ?? false,
                'expires_at' => $data['backup_addon_expires_at'] ?? $data['backup_expires_at'] ?? null,
            ];
        }

        if (!is_array($addon)) {
            return ['known' => false, 'state' => 'unknown', 'unlimited' => false, 'expires_at' => null];
        }

        $unlimited = (
            self::normalizeBoolField($addon['unlimited'] ?? false)
            || self::normalizeBoolField($addon['is_unlimited'] ?? false)
            || self::normalizeBoolField($addon['lifetime'] ?? false)
            || self::normalizeBoolField($addon['is_lifetime'] ?? false)
            || self::normalizeBoolField($addon['grandfathered'] ?? false)
        );
        $status = strtolower(trim((string)($addon['status'] ?? $addon['state'] ?? '')));
        $expiresAt = isset($addon['expires_at']) && is_string($addon['expires_at']) && trim($addon['expires_at']) !== ''
            ? trim($addon['expires_at'])
            : (isset($addon['expiresAt']) && is_string($addon['expiresAt']) && trim($addon['expiresAt']) !== '' ? trim($addon['expiresAt']) : null);

        $owned = array_key_exists('owned', $addon) && $addon['owned'] !== null
            ? self::normalizeBoolField($addon['owned'])
            : (array_key_exists('entitled', $addon) && $addon['entitled'] !== null ? self::normalizeBoolField($addon['entitled']) : null);
        $active = array_key_exists('active', $addon) && $addon['active'] !== null
            ? self::normalizeBoolField($addon['active'])
            : (array_key_exists('enabled', $addon) && $addon['enabled'] !== null ? self::normalizeBoolField($addon['enabled']) : null);
        $expiredFlag = array_key_exists('expired', $addon) && $addon['expired'] !== null
            ? self::normalizeBoolField($addon['expired'])
            : (array_key_exists('is_expired', $addon) && $addon['is_expired'] !== null ? self::normalizeBoolField($addon['is_expired']) : false);

        if ($unlimited && $owned !== false && $status !== 'missing' && $status !== 'not_owned') {
            return ['known' => true, 'state' => 'active', 'unlimited' => true, 'expires_at' => null];
        }
        if ($owned === false || in_array($status, ['missing', 'not_owned', 'none', 'unavailable', 'not_purchased'], true)) {
            return ['known' => true, 'state' => 'addon_missing', 'unlimited' => false, 'expires_at' => null];
        }
        if ($expiredFlag || $status === 'expired') {
            return ['known' => true, 'state' => 'addon_expired', 'unlimited' => false, 'expires_at' => $expiresAt];
        }
        if ($expiresAt !== null && !$unlimited) {
            $ts = strtotime($expiresAt);
            if ($ts !== false && $ts < time()) {
                return ['known' => true, 'state' => 'addon_expired', 'unlimited' => false, 'expires_at' => $expiresAt];
            }
        }
        if ($active === true || in_array($status, ['active', 'valid', 'lifetime', 'unlimited'], true) || ($owned === true && $active !== false)) {
            return ['known' => true, 'state' => 'active', 'unlimited' => $unlimited || $expiresAt === null, 'expires_at' => $expiresAt];
        }
        if ($active === false) {
            return ['known' => true, 'state' => 'addon_missing', 'unlimited' => false, 'expires_at' => $expiresAt];
        }
        return ['known' => false, 'state' => 'unknown', 'unlimited' => $unlimited, 'expires_at' => $expiresAt];
    }

    /**
     * API hata yanıtından makine tarafından okunabilir hata kodunu güvenli şekilde çıkarır.
     */
    public static function extractErrorCode(array $response): string
    {
        $candidates = [];
        if (isset($response['error_code']) && is_string($response['error_code'])) {
            $candidates[] = $response['error_code'];
        }
        if (isset($response['code']) && is_string($response['code'])) {
            $candidates[] = $response['code'];
        }
        if (is_array($response['data'] ?? null)) {
            $data = $response['data'];
            if (isset($data['error']['code']) && is_string($data['error']['code'])) {
                $candidates[] = $data['error']['code'];
            }
            if (isset($data['code']) && is_string($data['code'])) {
                $candidates[] = $data['code'];
            }
            if (isset($data['error']) && is_string($data['error'])) {
                $candidates[] = $data['error'];
            }
        }
        if (isset($response['error']) && is_string($response['error'])) {
            $candidates[] = $response['error'];
        }
        foreach ($candidates as $cand) {
            $clean = strtolower(trim($cand));
            if ($clean !== '' && preg_match('/^[a-z0-9_.-]{2,80}$/', $clean)) {
                return $clean;
            }
        }
        return '';
    }

    /**
     * Yedekleme API yanıtını ve (gerekirse) lisans bilgisini 5 kesin duruma ayırır (Panel 1.6.23–24+):
     *   - ok (liste dolu veya boş)
     *   - addon_missing (eklenti yok)
     *   - addon_expired (eklenti süresi dolmuş)
     *   - token_forbidden (API token yetkisi/kapsamı yok)
     *   - storage_unavailable (depo erişilemiyor / ağ veya sunucu hatası)
     */
    public static function classifyBackupAccess(array $response, ?array $licenseResponse = null): array
    {
        if (!empty($response['success'])) {
            return [
                'state'            => 'ok',
                'can_create'       => true,
                'can_manage'       => true,
                'code'             => 'ok',
                'customer_message' => '',
                'admin_message'    => '',
                'purchase_url'     => '',
            ];
        }

        $lang = self::getLangArray();
        $code = self::extractErrorCode($response);
        $httpCode = (int)($response['httpCode'] ?? 0);
        $rawDetail = strtolower(trim((string)(
            (is_array($response['data'] ?? null) ? ($response['data']['error']['message'] ?? $response['data']['message'] ?? '') : '')
            ?: ($response['error'] ?? '')
        )));

        $lic = self::extractBackupLicenseSummary($licenseResponse);

        $expiredCodes = [
            'backup_addon_expired', 'addon_expired', 'backup_license_expired',
            'entitlement_expired', 'license_expired', 'backup_subscription_expired',
        ];
        $missingCodes = [
            'backup_addon_required', 'addon_required', 'addon_not_owned', 'backup_not_licensed',
            'backup_disabled', 'backup_module_disabled', 'module_disabled', 'feature_disabled',
            'feature_not_licensed', 'license_blocked', 'plan_upgrade_required',
        ];
        $forbiddenCodes = [
            'forbidden', 'permission_denied', 'insufficient_permissions', 'insufficient_scope',
            'scope_required', 'token_scope_missing', 'unauthenticated', 'unauthorized', 'access_denied',
        ];
        $storageCodes = [
            'storage_unavailable', 'target_unavailable', 'backup_target_unavailable',
            'backup_target_not_found', 'storage_not_found', 'connection_failed',
            'proxmox_unreachable', 'upstream_unavailable', 'timeout',
        ];

        $state = 'storage_unavailable';
        if (in_array($code, $expiredCodes, true) || $lic['state'] === 'addon_expired') {
            $state = 'addon_expired';
        } elseif (in_array($code, $missingCodes, true) || $httpCode === 402 || $lic['state'] === 'addon_missing') {
            $state = 'addon_missing';
        } elseif (in_array($code, $forbiddenCodes, true)) {
            $state = 'token_forbidden';
        } elseif (in_array($code, $storageCodes, true)) {
            $state = 'storage_unavailable';
        } elseif (in_array($httpCode, [401, 403], true)) {
            if (str_contains($rawDetail, 'expired') || str_contains($rawDetail, 'süresi dol')) {
                $state = 'addon_expired';
            } elseif (str_contains($rawDetail, 'addon') || str_contains($rawDetail, 'eklenti') || str_contains($rawDetail, 'license') || str_contains($rawDetail, 'lisans')) {
                $state = 'addon_missing';
            } else {
                $state = 'token_forbidden';
            }
        }

        $purchaseUrl = in_array($state, ['addon_missing', 'addon_expired'], true) ? 'https://vmrobot.io' : '';

        switch ($state) {
            case 'addon_missing':
                return [
                    'state'            => 'addon_missing',
                    'can_create'       => false,
                    'can_manage'       => false,
                    'code'             => $code !== '' ? $code : 'backup_addon_required',
                    'customer_message' => $lang['vmr_backup_addon_missing'] ?? 'Yedekleme özelliği bu hizmet için etkin değil. Detaylı bilgi için destek ekibimizle iletişime geçebilirsiniz.',
                    'admin_message'    => 'VMRobot Yedekleme eklentisi bu lisansta tanımlı değil. Eklentiyi vmrobot.io üzerinden satın alıp etkinleştirin.',
                    'purchase_url'     => $purchaseUrl,
                ];
            case 'addon_expired':
                return [
                    'state'            => 'addon_expired',
                    'can_create'       => false,
                    'can_manage'       => false,
                    'code'             => $code !== '' ? $code : 'backup_addon_expired',
                    'customer_message' => $lang['vmr_backup_addon_expired'] ?? 'Yedekleme hizmeti şu anda geçici olarak kullanılamıyor. Lütfen destek ekibimizle iletişime geçin.',
                    'admin_message'    => 'VMRobot Yedekleme eklentisinin lisans süresi dolmuş. Eklentiyi vmrobot.io üzerinden yenileyin.',
                    'purchase_url'     => $purchaseUrl,
                ];
            case 'token_forbidden':
                return [
                    'state'            => 'token_forbidden',
                    'can_create'       => false,
                    'can_manage'       => false,
                    'code'             => $code !== '' ? $code : 'forbidden',
                    'customer_message' => $lang['vmr_backup_token_forbidden'] ?? 'Yedekleme işlemleri şu anda yetki nedeniyle kullanılamıyor. Lütfen destek ekibimizle iletişime geçin.',
                    'admin_message'    => 'Bağlı VMRobot API anahtarının yedekleme işlemleri için yetkisi (scope) bulunmuyor.',
                    'purchase_url'     => '',
                ];
            default:
                return [
                    'state'            => 'storage_unavailable',
                    'can_create'       => false,
                    'can_manage'       => false,
                    'code'             => $code !== '' ? $code : 'storage_unavailable',
                    'customer_message' => $lang['vmr_backup_storage_unavailable'] ?? 'Yedekleme deposuna şu anda ulaşılamıyor. Lütfen kısa süre sonra tekrar deneyin.',
                    'admin_message'    => 'Yedekleme deposu erişilemiyor (' . ($code !== '' ? $code : 'HTTP ' . $httpCode) . ').',
                    'purchase_url'     => '',
                ];
        }
    }

    /**
     * Kurulum POST isteğinin sunucu tarafında VM/iş oluşturmadan KESİN reddedilip reddedilmediğini doğrular.
     * Zaman aşımı (HTTP 0), HTTP 5xx, invalid_json veya bilinmeyen hata kodlarında ASLA null dışında değer dönmez
     * (böylece çift VM oluşumu kesinlikle engellenir).
     */
    public static function isDeterministicProvisionRejection(array $response): ?string
    {
        if (!empty($response['success'])) {
            return null;
        }
        $httpCode = (int)($response['httpCode'] ?? 0);
        if (!in_array($httpCode, [400, 401, 402, 403, 404, 409, 422], true)) {
            return null;
        }
        $code = self::extractErrorCode($response);
        if ($code === '' || in_array($code, ['invalid_json', 'request_failed', 'connection_failed', 'timeout', 'upstream_timeout'], true)) {
            return null;
        }
        $verifiedPreFlightCodes = [
            'pool_exhausted',
            'ip_pool_exhausted',
            'no_available_ip',
            'validation_failed',
            'invalid_parameters',
            'unauthenticated',
            'unauthorized',
            'forbidden',
            'permission_denied',
            'insufficient_permissions',
            'insufficient_scope',
            'license_blocked',
            'license_expired',
            'module_disabled',
            'connection_not_found',
            'template_not_found',
            'template_inactive',
            'template_not_ready',
            'template_unavailable',
            'template_incompatible',
            'node_not_found',
            'node_in_maintenance',
            'node_unavailable',
            'no_eligible_node',
            'storage_not_found',
            'storage_unavailable',
            'storage_full',
            'storage_capacity_exceeded',
            'insufficient_storage',
            'pool_not_found',
            'pool_disabled',
            'resource_pool_not_found',
            'plan_not_found',
            'plan_disabled',
            'plan_inactive',
            'insufficient_resources',
            'host_quota_exceeded',
            'node_quota_exceeded',
            'quota_exceeded',
            'resource_limit_exceeded',
            'minimum_resources_not_met',
            'duplicate_name',
            'name_already_exists',
        ];
        return in_array($code, $verifiedPreFlightCodes, true) ? $code : null;
    }

}

