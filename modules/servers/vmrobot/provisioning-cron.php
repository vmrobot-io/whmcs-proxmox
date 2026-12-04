<?php
/** Optional CLI-only tracking when the host's full WHMCS cron is not enabled. */
if (PHP_SAPI!=='cli') {http_response_code(404);exit;}
$bootstrap=dirname(__DIR__,3).'/init.php';
if (($argv[1]??'')==='--check') {
    echo json_encode(['bootstrap_readable'=>is_readable($bootstrap),'curl_available'=>extension_loaded('curl'),'php_version'=>PHP_VERSION]);exit;
}
require $bootstrap;
require_once __DIR__.'/lib/Api.php';
require_once __DIR__.'/lib/Helpers.php';
require_once __DIR__.'/lib/ProvisioningPoll.php';
echo json_encode(\VMRobot\ProvisioningPoll::run()).PHP_EOL;
