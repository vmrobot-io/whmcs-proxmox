# VMRobot WHMCS 1.1.0

VMRobot panel API üzerinden Proxmox sunucu kurulumu, güç yönetimi, işletim sistemi yeniden kurulumu, kaynak güncellemesi, snapshot, yedekleme, rDNS ve güvenli web konsol erişimi sağlayan WHMCS sunucu modülü. Her hizmetin olayları ayrı kaydedilir. Panel `1.6.25-beta` uyumluluğu için güncellenmiştir.

## 1.1.0 Yenilikleri

- **Yedekleme eklentisi ve yetki ayrımı (Panel 1.6.23–24):** Müşteri ekranında `eklenti yok`, `süresi doldu`, `API anahtarı yetkisiz`, `depo erişilemiyor` ve `boş liste` durumları ayrıştırılır; izin yokken yedek oluşturma/yönetim düğmeleri kapatılır. Satın alma/yenileme bağlantısı yalnız WHMCS yönetici hizmet sekmesinde gösterilir; eski lisanslardaki süresiz haklar korunur.
- **Windows RDP ve özel SSH/RDP portları (Panel 1.6.21+):** Gerçek bağlantı yöntemi (SSH/RDP), port, özel port göstergesi ve kopyalanabilir bağlantı komutu gösterilir; eski paneller için SSH 22 ve RDP 3389 geri dönüşü korunur.
- **Çoklu Proxmox kaynak havuzu kurtarma (Panel 1.6.25+):** Belirsiz kurulum sonrası kurtarma eşleştirmesi, sınırı kaldırmadan ya doğrudan `connection_id` ya da doğrulanmış `resource_pool_id` üyeliğiyle yapılır ve yerleşilen gerçek bağlantı kaydedilir.
- **Kesin ön-kontrol retleri:** Yalnız sunucu tarafında VM/görev oluşturmadan reddedilen doğrulanmış 4xx ön-kontrol kodları (`pool_exhausted`, `storage_full`, `host_quota_exceeded`, `minimum_resources_not_met` vb.) düzeltme sonrası tekrar denenebilir; zaman aşımı ve 5xx yanıtlarında ikinci POST gönderilmez.
- **Hazır plan, uygulama hazırlığı ve güncelleyici:** Opsiyonel ürün-bazlı `plan_id` (`configoption8`), indirilen/tamamlanmamış şablonların filtrelenmesi, uygulama minimum kaynak ve `app_ready` kapısı, panel origin VNC konsolu doğrulaması, dinamik `version.json` yazımı + semantik sürüm/SHA-256 karşılaştırması ve `manifest.json` `php_min: "8.1"` hizalaması eklendi.

## Kurulum

ZIP içindeki `modules/servers/vmrobot` ve `includes/hooks/vmrobot_checkout.php` dosyalarını WHMCS köküne yerleştirin. Hook dosyası sipariş ekranındaki işletim sistemi ve uygulama seçimini yükler. Önceki dosyaları yedekleyin. PHP 8.1 veya üstü, cURL, ZipArchive, WHMCS veritabanı ve çalışan sistem cron gereklidir. Gerçek WHMCS sürümü ve PHP eşleşmesi WHMCS'nin desteklediği kombinasyon olmalıdır; bu paket tüm sürümlerde canlı test edildiğini iddia etmez.

WHMCS Sunucular bölümünde VMRobot tipini, hosting firmasının VMRobot panel HTTPS adresini ve Bearer API tokenını tanımlayın. Tokenı Access Hash alanına yazın. API adresi panel kökü veya `/api/v1` ile bitebilir; modül bu eki tekilleştirir. Hizmeti doğru WHMCS sunucusuna bağlayın. Üründe doğru Proxmox bağlantısını, o bağlantıya ait şablonu ve CPU/RAM/disk değerlerini ayarlayın. RAM MB, disk GB olarak tanımlanır; satın alınan WHMCS Configurable Options birimli değerleri de desteklenir. Müşteri serbest metin alanları kaynak yetkisi değildir.

## Ödeme sonrası otomatik kurulum

Ürün Module Settings bölümünde **Automatically setup the product as soon as the first payment is received** seçilmelidir. Ödeme WHMCS tarafından onaylandığında native `CreateAccount` çağrılır. Manuel/fraud onayı ve ödeme kuralları korunur. Müşteri sayfası ve durum sorguları kurulum başlatmaz.

WHMCS'de `Free` ödeme türündeki üründe fatura/ödeme olayı oluşmaz. Bu ürünler için native **Automatically setup the product as soon as an order is placed** seçeneğini kullanın. Ücretli ürünü bu ayara çevirmeyin; ilk ödeme sonrası kurulum ayarını koruyun. Siparişin yönetici listesinde Pending görünmesi, hizmetin otomatik Active olmasını ve VM'nin kurulmasını engellemez.

WHMCS native sözleşmesi `success` veya hata kabul eder. API geçerli makine UUID döndürdüğünde veya HTTP 201 ile isteği kabul ettiğinde modül kabul bilgisini kalıcı kaydedip `success` döner. UUID dönmeyen yanıt, hizmete ait rastgele ad belirteci ve bağlantı üzerinden yalnız okuma yapılarak eşleştirilir. WHMCS hizmeti Aktif yapıp karşılama e-postasını gönderebilir; Proxmox kurulumu bu sırada devam edebilir. Müşteri ekranı gerçek `access_ready` ve VM durumunu izler. API sonucu belirsizse istek tekrar gönderilmez. Yalnız API'nin VM oluşturmadan döndürdüğü kesin `422 pool_exhausted` hatası yeniden denenebilir. Mevcut VM eşleştirmesi zaman aşımı/404 yüzünden otomatik silinmez veya yeniden oluşturulmaz.

Native WHMCS cron çalışıyorsa `AfterCronJob` kurulumları izler. İsteğe bağlı, yalnız VM durumunu okuyan `modules/servers/vmrobot/provisioning-cron.php` dosyası da sunucunun WHMCS ile uyumlu CLI PHP sürümüyle beş dakikada bir çalıştırılabilir. `--check` kurulumu doğrular. Bu dosya HTTP erişimini reddeder; fatura, ödeme, yeni kurulum ve silme işlerini çalıştırmaz. WHMCS'nin ana otomasyon görevinin yerine geçmez.

İlk başarılı kurulumda `mod_vmrobot_provisioning` ve olay kayıtlarında `mod_vmrobot_activity_logs` tabloları otomatik hazırlanır. Veritabanı kullanıcısı gerekli tablo oluşturma yetkisine sahip olmalıdır. Kurulum kilidi MySQL/MariaDB `GET_LOCK` kullanır; tek yazma bağlantısında alınır/bırakılır.

## Olay kayıtları

Hizmet ekranındaki olaylar: kurulum gönderimi/kabulü/hazır olması, kurtarılan eşleştirme, müşteri işlemleri ve yönetici güç/kaynak/parola/yeniden kurulum işlemleri. API olaylarında yalnız mevcut makinenin UUID'si birebir eşleşen kayıtlar gösterilir. WHMCS Activity Log'a kısa işlem özetleri yazılır. Ayrıntılı transport tanısı için WHMCS Module Log'u etkinleştirin; sadece yöntem ve HTTP/JSON durumu kaydedilir. Token, parola, ham API yanıtı ve konsol bileti loglanmaz. Her hizmet için son 1000 yerel olay tutulur.

## API bölgeleri ve erişim sınırları

api-tr, api-tr-2 ve api-de bağlantıları hosting firmasının VMRobot paneli tarafından yönetilir. Bu modül **panel Bearer API** sözleşmesini kullanır; imzalı bölgesel merkez API'lerine doğrudan Bearer bağlanmak aynı yetkilendirme değildir. TLS doğrulaması kapatılamaz. Konsol yalnız panelin HTTPS origin'i ve `https://api-tr.vmrobot.io`, `https://api-tr-2.vmrobot.io`, `https://api-de.vmrobot.io` origin'leri için açılır.

Müşteriler genel yedekleme hedeflerini/zamanlayıcılarını listeleyemez veya tetikleyemez. Yedek oluşturmak için ürünün 7. modül alanına **Yedekleme Hedef UUID** yazılır; müşterinin gönderdiği hedef kullanılmaz. Snapshot/yedek geri yükleme ve silmede kayıt mevcut makine listesinde doğrulanır. PTR değişikliği için adres UUID'sinin API'de aynı makineye bağlı olması gerekir. WHMCS sipariş/hizmet kaydını silmek VM'yi otomatik silmez; altyapı silme native **TerminateAccount** üzerinden açıkça yapılmalıdır.

Bu modülün müşteri ekranı ve işlemleri WHMCS native `checkContactPermission('manageproducts')` kontrolünü gerektirir; ekran sunucu parolası ve yönetim verileri içerir. Sadece hizmeti görüntüleme izni yeterli değildir. Bu izin işlevini sağlamayan sürümde erişim engellenir; o sürümün gerçek permission API'sine uyarlama gerekir.

## Kontrol durumu

02.12.2026 tarihinde `1.1.0` paketi için tüm PHP/JavaScript sözdizimi kontrolleri, birim/regresyon testleri ve şablon/manifest bütünlüğü doğrulandı. Önceki 14.10.2026 canlı kontrolüne ek olarak, Panel `1.6.25-beta` üzerinde çoklu Proxmox havuzu, özel portlu Windows/Linux yeniden kurulumu, yedekleme lisans ayrımı ve canlı geçiş kabul testleri canlı panel ortamında ayrıca yürütülmelidir.

Resmi kaynaklar: https://developers.whmcs.com/provisioning-modules/core-module-functions/ ve https://docs.whmcs.com/8-0-9/products/product-tutorials/automatically-provision-services/
