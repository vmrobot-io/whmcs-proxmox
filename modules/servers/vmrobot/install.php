<?php
/**
 * VMRobot — Modül Kurulum & Tanılama Yardımcısı
 *
 * Bu script WHMCS'te VMRobot modülü için gerekli custom field alanlarını toplu olarak doğrular ve oluşturur.
 * Güvenlik için yalnızca oturum açmış WHMCS yöneticileri veya CLI üzerinden çalıştırılabilir.
 *
 * @package    WHMCS
 * @author     VMRobot
 */

// 1. WHMCS init
$whmcsRoot = dirname(__FILE__, 4); // modules/servers/vmrobot → whmcs root
if (!file_exists($whmcsRoot . '/init.php')) {
    http_response_code(500);
    die('Hata: WHMCS kök dizini init.php bulunamadı: ' . htmlspecialchars($whmcsRoot));
}
require_once $whmcsRoot . '/init.php';

use WHMCS\Database\Capsule;
use WHMCS\Session;

// 2. Yetkilendirme Kontrolü (Sadece oturum açmış Admin veya CLI)
$isCli = (php_sapi_name() === 'cli');
$adminId = Session::get('adminid');

if (!$isCli && (empty($adminId) || (int)$adminId <= 0)) {
    http_response_code(403);
    die('<!DOCTYPE html><html><head><meta charset="utf-8"><title>403 Yetkisiz Erişim</title><style>body{font-family:sans-serif;background:#0f172a;color:#f8fafc;padding:50px;text-align:center;} .card{background:#1e293b;border-radius:12px;padding:30px;max-width:500px;margin:0 auto;box-shadow:0 10px 25px rgba(0,0,0,0.5);} h2{color:#ef4444;} a{color:#38bdf8;text-decoration:none;font-weight:600;}</style></head><body><div class="card"><h2>403 — Yetkisiz Erişim</h2><p>Bu aracı çalıştırmak için lütfen önce <strong>WHMCS Yönetici Panelinize</strong> giriş yapın.</p><p><a href="../../../admin/">Admin Paneline Giriş Yap</a></p></div></body></html>');
}

if (!$isCli) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        $token = function_exists('generate_token') ? generate_token('plain') : '';
        echo '<form method="post"><input type="hidden" name="token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '"><button type="submit">VMRobot alanlarını doğrula / oluştur</button></form>';
        exit;
    }
    if (!function_exists('check_token')) { http_response_code(403); exit('CSRF doğrulayıcı yok.'); }
    check_token('WHMCS.admin.default');
}

$results = [];

// 3. VMRobot kullanan tüm ürünleri bul ve custom field'ları oluştur
$products = Capsule::table('tblproducts')
    ->where('servertype', 'vmrobot')
    ->get();

if ($products->isEmpty()) {
    $results[] = [
        'status'  => 'warning',
        'message' => 'VMRobot modülünü kullanan hiçbir ürün bulunamadı. Önce Ürünler/Hizmetler sayfasından VMRobot modüllü bir paket oluşturun.',
    ];
} else {
    foreach ($products as $product) {
        $exists = Capsule::table('tblcustomfields')
            ->where('relid', $product->id)
            ->whereIn('fieldname', ['vmrobot_machine_id', 'machine_id'])
            ->where('type', 'product')
            ->exists();

        if (!$exists) {
            Capsule::table('tblcustomfields')->insert([
                'type'        => 'product',
                'relid'       => $product->id,
                'fieldname'   => 'vmrobot_machine_id',
                'fieldtype'   => 'text',
                'description' => 'VMRobot Makine UUID (Otomatik — Silmeyin)',
                'adminonly'   => 'on',
                'required'    => '',
                'showorder'   => '',
                'showinvoice' => '',
                'sortorder'   => 99,
            ]);
            $results[] = [
                'status'  => 'success',
                'message' => '✅ Ürün #' . $product->id . ' (' . $product->name . ') için `vmrobot_machine_id` özel alanı başarıyla oluşturuldu.',
            ];
        } else {
            $results[] = [
                'status'  => 'info',
                'message' => 'ℹ️ Ürün #' . $product->id . ' (' . $product->name . ') zaten `vmrobot_machine_id` özel alanına sahip.',
            ];
        }
    }
}

if ($isCli) {
    echo "=== VMRobot Kurulum Sonuçları ===\n";
    foreach ($results as $r) {
        echo "[" . strtoupper($r['status']) . "] " . $r['message'] . "\n";
    }
    exit(0);
}

?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>VMRobot WHMCS — Kurulum & Tanılama</title>
<style>
body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0F172A; color: #F8FAFC; padding: 40px 20px; }
.container { max-width: 680px; margin: 0 auto; background: #1E293B; border-radius: 16px; padding: 32px; border: 1px solid #334155; box-shadow: 0 12px 36px rgba(0,0,0,0.4); }
h2 { color: #38BDF8; margin-top: 0; display: flex; align-items: center; gap: 10px; font-size: 1.5rem; }
.box { background: #0F172A; border: 1px solid #334155; border-radius: 10px; padding: 20px; margin-top: 20px; }
.box p { margin: 8px 0; font-size: 0.95rem; line-height: 1.5; }
.ok { color: #4ADE80; font-weight: 500; }
.warn { color: #FBBF24; font-weight: 500; }
.info { color: #94A3B8; }
.footer { margin-top: 24px; color: #64748B; font-size: 0.85rem; text-align: center; }
</style>
</head>
<body>
<div class="container">
    <h2>🚀 VMRobot WHMCS Kurulum & Tanılama</h2>
    <div class="box">
        <?php foreach ($results as $r): ?>
            <p class="<?= $r['status'] === 'success' ? 'ok' : ($r['status'] === 'warning' ? 'warn' : 'info') ?>">
                <?= htmlspecialchars($r['message']) ?>
            </p>
        <?php endforeach; ?>
    </div>
    <div class="footer">
        🔒 Bu sayfaya yalnızca oturum açmış WHMCS Yöneticileri erişebilir.
    </div>
</div>
</body>
</html>
