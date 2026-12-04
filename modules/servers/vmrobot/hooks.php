<?php
/**
 * VMRobot WHMCS Event Hooks
 *
 * WHMCS ürün alanlarını ve hizmet görünümünü hazırlar. VM silme yalnız native TerminateAccount ile yapılır.
 * Ayrıca VMRobot hizmet detayları sayfasında gereksiz yan menüleri (Overview/Actions) kaldırır
 * ve VMRobot ürünleri kaydedildiğinde özel alanları otomatik doğrular.
 *
 * @package    WHMCS
 * @author     VMRobot
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly.');
}
if (defined('VMROBOT_HOOKS_REGISTERED')) return;
define('VMROBOT_HOOKS_REGISTERED', true);

use WHMCS\Database\Capsule;

require_once __DIR__ . '/lib/Api.php';
require_once __DIR__ . '/lib/Helpers.php';
require_once __DIR__ . '/lib/Checkout.php';

// Prepare the native field before the order template assembles its form.
add_hook('ClientAreaPageCart', 10, static function(array $vars): array {
    if (\VMRobot\Checkout::requestValue('a')==='confproduct') {
        $index=filter_var(\VMRobot\Checkout::requestValue('i'),FILTER_VALIDATE_INT);
        if ($index !== false && $index !== null) {
            $pid=(int)(\VMRobot\Checkout::cartItem((int)$index)['pid']??0);
            if ($pid && \VMRobot\Checkout::params($pid)) \VMRobot\Checkout::ensureField($pid);
        }
    }
    $result=\VMRobot\Checkout::cartVariables($vars);
    $catalog=\VMRobot\Checkout::footer($vars);
    if($catalog!=='')$result['footeroutput']=(string)($vars['footeroutput']??'').$catalog;
    return $result;
});
add_hook('ClientAreaFooterOutput', 10, [\VMRobot\Checkout::class,'footer']);
add_hook('ShoppingCartValidateProductUpdate', 10, [\VMRobot\Checkout::class,'validate']);

// Status synchronization never creates VMs, changes billing status or bypasses payment.
add_hook('AfterCronJob', 1, static function (): void {
    require_once __DIR__.'/lib/ProvisioningPoll.php';
    \VMRobot\ProvisioningPoll::run();
});

// Record deletion is not infrastructure termination. Use native TerminateAccount.

add_hook('ProductEdit', 1, function ($vars) {
    $productId = (int) ($vars['pid'] ?? $vars['productid'] ?? 0);
    if (!$productId) {
        return;
    }

    try {
        $prod = Capsule::table('tblproducts')->where('id', $productId)->first();
        if ($prod && ($prod->servertype ?? '') === 'vmrobot') {
            if (class_exists('\VMRobot\Helpers')) {
                \VMRobot\Helpers::ensureCustomFieldExists($productId);
            }
        }
    } catch (\Throwable $t) {}
});

// =============================================================================
// 4. VMROBOT HİZMET SAYFASINDA GEREKSİZ SİDEBARLARI (OVERVIEW/ACTIONS) KALDIR
// =============================================================================

add_hook('ClientAreaPrimarySidebar', 100, function ($primarySidebar) {
    if (is_null($primarySidebar)) {
        return;
    }

    $id = (int) ($_REQUEST['id'] ?? 0);
    $isVmRobot = false;

    if ($id > 0) {
        try {
            $hosting = Capsule::table('tblhosting')
                ->join('tblproducts', 'tblproducts.id', '=', 'tblhosting.packageid')
                ->where('tblhosting.id', $id)
                ->where('tblproducts.servertype', 'vmrobot')
                ->first();
            if ($hosting) {
                $isVmRobot = true;
            }
        } catch (\Throwable $t) {}
    }

    if ($isVmRobot) {
        $removeList = [
            'Service Details Overview',
            'Service Details Actions',
            'Overview',
            'Actions',
        ];
        foreach ($removeList as $item) {
            if (!is_null($primarySidebar->getChild($item))) {
                $primarySidebar->removeChild($item);
            }
        }
    }
});

add_hook('ClientAreaSecondarySidebar', 100, function ($secondarySidebar) {
    if (is_null($secondarySidebar)) {
        return;
    }

    $id = (int) ($_REQUEST['id'] ?? 0);
    $isVmRobot = false;

    if ($id > 0) {
        try {
            $hosting = Capsule::table('tblhosting')
                ->join('tblproducts', 'tblproducts.id', '=', 'tblhosting.packageid')
                ->where('tblhosting.id', $id)
                ->where('tblproducts.servertype', 'vmrobot')
                ->first();
            if ($hosting) {
                $isVmRobot = true;
            }
        } catch (\Throwable $t) {}
    }

    if ($isVmRobot) {
        $removeList = [
            'Service Details Actions',
            'Actions',
            'Overview',
            'Service Details Overview',
        ];
        foreach ($removeList as $item) {
            if (!is_null($secondarySidebar->getChild($item))) {
                $secondarySidebar->removeChild($item);
            }
        }
    }
});

// Provisioning follows WHMCS native product automation, payment and approval checks.
