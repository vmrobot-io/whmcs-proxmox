<?php
 
if (!defined('WHMCS')) exit;
$vmrobotHookFile = dirname(__DIR__, 2) . '/modules/servers/vmrobot/hooks.php';
if (is_file($vmrobotHookFile)) require_once $vmrobotHookFile;
