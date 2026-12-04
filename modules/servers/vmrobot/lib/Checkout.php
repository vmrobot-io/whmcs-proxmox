<?php
namespace VMRobot;
use WHMCS\Database\Capsule;
require_once __DIR__.'/checkout/Catalog.php';

final class Checkout
{
    public static function requestValue(string $key): mixed
    {
        $query=[];parse_str((string)parse_url($_SERVER['REQUEST_URI']??'',PHP_URL_QUERY),$query);
        return $query[$key]??$_GET[$key]??$_POST[$key]??null;
    }
    public static function cartItem(int $index): array
    {
        $cart=$_SESSION['cart']??[];
        if(class_exists('\WHMCS\Session')&&method_exists('\WHMCS\Session','get')) {
            $native=\WHMCS\Session::get('cart');if(is_array($native))$cart=$native;
        }
        $item=$cart['products'][$index]??[];return is_array($item)?$item:[];
    }
    public static function params(int $productId): array
    {
        $p=Capsule::table('tblproducts')->where('id',$productId)->where('servertype','vmrobot')->first();if(!$p)return [];
        $params=['packageid'=>$productId];for($i=1;$i<=8;$i++)$params['configoption'.$i]=$p->{'configoption'.$i}??'';
        if (!empty($p->servergroup)) {
            $server=Capsule::table('tblservers')->join('tblservergroupsrel','tblservergroupsrel.serverid','=','tblservers.id')->where('tblservergroupsrel.groupid',(int)$p->servergroup)->where('tblservers.type','vmrobot')->where('tblservers.disabled',0)->orderBy('tblservers.id')->value('tblservers.id');
            $params['serverid']=(int)$server;
        } else {
            $params['serverid']=(int)Capsule::table('tblservers')->where('type','vmrobot')->where('disabled',0)->where('active',1)->value('id');
        }
        return $params;
    }
    public static function ensureField(int $pid): int
    {
        $name='vmrobot_order_template|İşletim Sistemi / Uygulama';
        $lock='vmrobot_checkout_'.$pid;
        $got=Capsule::connection()->selectOne('SELECT GET_LOCK(?, 5) AS acquired',[$lock]);
        if (!$got || (int)$got->acquired!==1) throw new \RuntimeException('Sipariş alanı hazırlanamadı.');
        try {
            $row=Capsule::table('tblcustomfields')->where('relid',$pid)->where('type','product')->where('fieldname',$name)->first();if($row)return (int)$row->id;
            return (int)Capsule::table('tblcustomfields')->insertGetId(['relid'=>$pid,'type'=>'product','fieldname'=>$name,'fieldtype'=>'text','description'=>'VMRobot kurulum şablonu','adminonly'=>'','required'=>'','showorder'=>'on','showinvoice'=>'','sortorder'=>20]);
        } finally {Capsule::connection()->selectOne('SELECT RELEASE_LOCK(?) AS released',[$lock]);}
    }
    public static function rows(array $params): array
    {
        $cfg=Helpers::resolveParams($params);return \VMRobotCheckout\Catalog::rows(Helpers::makeApi($params)->getTemplates($cfg['connection_id'],false),$cfg['connection_id']);
    }
    /**
     * Ürünün temel kaynaklarını WHMCS Configurable Options ile uyumlu şekilde çözer.
     * Müşterinin yükseltebileceği kaynak boyutları checkout'ta yanlışlıkla gizlenmez veya engellenmez.
     */
    private static function effectiveResources(int $pid, array $cfg, array $submittedConfigOptions = [], bool $forRender = false): array
    {
        $res = [
            'cores'     => (int)($cfg['cores'] ?? 0),
            'memory_mb' => (int)($cfg['memory_mb'] ?? 0),
            'disk_gb'   => (int)($cfg['disk_gb'] ?? 0),
        ];
        if ($pid <= 0 || !class_exists('\WHMCS\Database\Capsule')) {
            return $res;
        }
        try {
            $opts = Capsule::table('tblproductconfiglinks')
                ->join('tblproductconfigoptions', 'tblproductconfigoptions.gid', '=', 'tblproductconfiglinks.gid')
                ->where('tblproductconfiglinks.pid', $pid)
                ->select('tblproductconfigoptions.id', 'tblproductconfigoptions.optionname', 'tblproductconfigoptions.optiontype')
                ->get();
            foreach ($opts as $opt) {
                $rawName = strtolower(trim(explode('|', (string)($opt->optionname ?? ''), 2)[0]));
                $dim = null;
                $parseType = null;
                if (in_array($rawName, ['cores', 'cpu', 'cpu_cores', 'cekirdek'], true)) {
                    $dim = 'cores'; $parseType = 'cores';
                } elseif (in_array($rawName, ['memory_mb', 'memory', 'ram', 'ram_mb'], true)) {
                    $dim = 'memory_mb'; $parseType = 'memory';
                } elseif (in_array($rawName, ['disk_gb', 'disk', 'storage', 'hdd', 'ssd', 'alan'], true)) {
                    $dim = 'disk_gb'; $parseType = 'disk';
                }
                if ($dim === null) continue;
                if ($forRender) {
                    $res[$dim] = 0;
                    continue;
                }
                $optId = (int)($opt->id ?? 0);
                if ($optId > 0 && array_key_exists($optId, $submittedConfigOptions) && $submittedConfigOptions[$optId] !== '') {
                    $rawVal = $submittedConfigOptions[$optId];
                    if ((int)($opt->optiontype ?? 0) === 4) {
                        $parsed = Helpers::parseResource($rawVal, $parseType);
                    } else {
                        $subName = (string)Capsule::table('tblproductconfigoptionssub')->where('id', (int)$rawVal)->value('optionname');
                        $subLeft = trim(explode('|', $subName, 2)[0]);
                        $parsed = $subLeft !== '' ? Helpers::parseResource($subLeft, $parseType) : 0;
                    }
                    $res[$dim] = $parsed > 0 ? $parsed : 0;
                } else {
                    $res[$dim] = 0;
                }
            }
        } catch (\Throwable $ignored) {}
        return $res;
    }

    public static function footer(array $vars): string
    {
        if (self::requestValue('a')!=='confproduct')return '';
        $index=filter_var(self::requestValue('i'),FILTER_VALIDATE_INT);if($index===false||$index===null)return '';
        $item=self::cartItem($index);$pid=(int)($item['pid']??0);$params=self::params($pid);if(!$params)return '';
        try {
            $field=self::ensureField($pid);
            $cfg=Helpers::resolveParams($params);
            $effRes=self::effectiveResources($pid,$cfg,[],true);
            $rows=\VMRobotCheckout\Catalog::filterForResources(self::rows($params),$effRes);
            return \VMRobotCheckout\Catalog::render($rows,'customfield['.$field.']',(string)($item['customfields'][$field]??''),$cfg['template_id'],'[name="customfield['.$field.']"]');
        } catch(\Throwable $e){return '';}
    }
    public static function validate(array $vars): array
    {
        $index=filter_var($vars['i']??$_POST['i']??null,FILTER_VALIDATE_INT);if($index===false||$index===null)return [];
        $item=self::cartItem($index);$pid=(int)($item['pid']??0);$params=self::params($pid);if(!$params)return [];
        $field=self::ensureField($pid);$selected=$vars['customfield'][$field]??$_POST['customfield'][$field]??'';
        $cfg=Helpers::resolveParams($params);
        if($selected==='') {
            if(empty($cfg['template_id'])) {
                return ['Lütfen sunucunuza kurulacak bir işletim sistemi veya hazır uygulama seçin.'];
            }
            $selected=(string)$cfg['template_id'];
        }
        if(!is_string($selected))return ['Geçerli bir işletim sistemi veya uygulama seçin.'];
        $submittedOpts = is_array($vars['configoption'] ?? null) ? $vars['configoption'] : (is_array($_POST['configoption'] ?? null) ? $_POST['configoption'] : []);
        $effRes = self::effectiveResources($pid, $cfg, $submittedOpts, false);
        try {
            foreach(self::rows($params) as $row) {
                if(strcasecmp($row['id'],$selected)!==0) continue;
                $resErr=\VMRobotCheckout\Catalog::meetsResources($row,$effRes);
                return $resErr !== null ? [$resErr] : [];
            }
        }catch(\Throwable $e){return ['Kurulum seçenekleri doğrulanamadı. Lütfen tekrar deneyin.'];}
        return ['Seçtiğiniz kurulum şablonu bu ürünün bağlantısında bulunamadı veya kullanıma hazır değil.'];
    }

    /** Friendly cart text only; the UUID stored in the native cart remains untouched. */
    public static function cartVariables(array $vars): array
    {
        if (!is_array($vars['products'] ?? null)) return [];
        $products=$vars['products'];$catalogs=[];
        foreach ($products as $index => &$product) {
            if (!is_array($product) || !is_array($product['productinfo'] ?? null)) continue;
            $item=self::cartItem((int)$index);
            $pid=(int)($item['pid']??0);
            try {
                $params=self::params($pid);if (!$params) continue;
                $field=Capsule::table('tblcustomfields')->where('relid',$pid)->where('type','product')->where('fieldname','vmrobot_order_template|İşletim Sistemi / Uygulama')->first();
                if (!$field) continue;
                $selected=$item['customfields'][(int)$field->id]??'';
                if (!is_string($selected) || $selected==='') continue;
                if (!isset($catalogs[$pid])) $catalogs[$pid]=self::rows($params);
                foreach ($catalogs[$pid] as $row) {
                    if ($row['id']!==$selected) continue;
                    $label=htmlspecialchars((string)$row['name'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
                    $suffix=' ['.$label.']';
                    if ($label!=='' && !str_ends_with((string)($product['productinfo']['name']??''),$suffix)) $product['productinfo']['name'].=$suffix;
                    break;
                }
            } catch (\Throwable $e) { /* A display failure must not alter the order. */ }
        }
        unset($product);
        return ['products'=>$products];
    }
}
