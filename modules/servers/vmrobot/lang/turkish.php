<?php
/**
 * VMRobot WHMCS Provisioning Module Language File - Turkish
 */

$_LANG['vmr_welcome']                  = 'Hoş Geldiniz';
$_LANG['vmr_rdns_disabled'] = 'Bu bağlantıda Reverse DNS hizmeti etkin değil.';
$_LANG['vmr_rdns_unavailable'] = 'Reverse DNS bilgisi şu anda alınamıyor.';
$_LANG['vmr_error_guest_agent'] = 'Sunucunun guest agent servisi henüz hazır değil. Parola değiştirmeden önce sunucuyu başlatıp açılışın tamamlanmasını bekleyin.';
$_LANG['vmr_error_machine_busy'] = 'Sunucuda başka bir işlem sürüyor. İşlem bittikten sonra tekrar deneyin.';
$_LANG['vmr_error_task_failed'] = 'Altyapı görevi tamamlanamadı. İşlem geçmişini kontrol edin; güç veya geri yükleme işlemi sürüyorsa bitmesini bekleyin.';
$_LANG['vmr_error_boot_failed'] = 'Sunucu açılış sonrasında hazır olamadı. İşlem geçmişini ve Proxmox görevini kontrol edin.';
$_LANG['vmr_no_expiry']                = 'Süre sınırı yok';
$_LANG['vmr_subtitle']                 = 'Sanal sunucunuz VMRobot altyapısında kuruluyor';
$_LANG['vmr_step1_base']               = 'Disk alanı hazırlanıyor...';
$_LANG['vmr_step1_done']               = 'Disk alanı hazırlanması tamamlandı.';
$_LANG['vmr_step2_base']               = 'İşletim sistemi şablonu kopyalanıyor...';
$_LANG['vmr_step2_done']               = 'İşletim sistemi şablonu kopyalandı.';
$_LANG['vmr_step3_base']               = 'Ağ ayarları yapılandırılıyor...';
$_LANG['vmr_step3_done']               = 'Ağ ayarları yapılandırıldı.';
$_LANG['vmr_step4_base']               = 'Güvenlik kuralları uygulanıyor...';
$_LANG['vmr_step4_done']               = 'Güvenlik kuralları uygulandı.';
$_LANG['vmr_step5_base']               = 'Sistem başlatılıyor...';
$_LANG['vmr_step5_done']               = 'Sistem başlatıldı.';
$_LANG['vmr_retry']                    = 'Tekrar Dene';
$_LANG['vmr_live_connecting']          = 'VMRobot altyapısına canlı bağlanılıyor, lütfen bekleyin...';
$_LANG['vmr_setup_completed']          = 'Kurulum %100 tamamlandı! Yönetim paneli açılıyor...';
$_LANG['vmr_setup_error_title']        = 'Kurulum Hatası';

$_LANG['vmr_tab_overview']             = 'Genel Bakış';
$_LANG['vmr_tab_graphics']             = 'Grafikler';
$_LANG['vmr_tab_backups']              = 'Yedekler';
$_LANG['vmr_tab_snapshots']            = 'Anlık Görüntüler (Snapshots)';
$_LANG['vmr_tab_network']              = 'Ağ & Reverse DNS';
$_LANG['vmr_tab_activity']             = 'İşlem Geçmişi';
$_LANG['vmr_tab_settings']             = 'Yönetim & Yeniden Kur';
$_LANG['vmr_vnc_console']              = 'VNC KONSOL';
$_LANG['vmr_vnc_info']                 = 'VNC Konsol erişimi doğrudan SSH/Terminal üzerinden sağlanmaktadır. Lütfen sunucu IP adresiniz ve root parolanız ile terminal bağlantısı kurunuz.';

$_LANG['vmr_status_running']           = 'AKTİF (ÇALIŞIYOR)';
$_LANG['vmr_status_stopped']           = 'DURDURULDU';

$_LANG['vmr_cpu']                      = 'İŞLEMCİ';
$_LANG['vmr_ram']                      = 'BELLEK';
$_LANG['vmr_disk']                     = 'DEPOLAMA';
$_LANG['vmr_network']                  = 'AĞ / TRAFİK';

$_LANG['vmr_server_info_title']        = 'Sunucu Bilgileri & Erişim';
$_LANG['vmr_server_name']              = 'Sunucu Adı';
$_LANG['vmr_username']                 = 'Kullanıcı Adı';
$_LANG['vmr_status']                   = 'Durum';
$_LANG['vmr_package']                  = 'Paket Adı';
$_LANG['vmr_uptime']                   = 'Çalışma Süresi (Uptime)';
$_LANG['vmr_ip_address']               = 'IP Adresi';
$_LANG['vmr_gateway']                  = 'Gateway';
$_LANG['vmr_root_password']            = 'Root Parolası';
$_LANG['vmr_os']                       = 'İşletim Sistemi';
$_LANG['vmr_created_at']               = 'Oluşturulma';
$_LANG['vmr_copied']                   = 'Kopyalandı!';
$_LANG['vmr_copy']                     = 'Kopyala';
$_LANG['vmr_show_hide_pass']           = 'Şifreyi Göster / Gizle';
$_LANG['vmr_calculating']              = 'Hesaplanıyor...';

$_LANG['vmr_time_remaining_label']     = 'KALAN HİZMET SÜRESİ';
$_LANG['vmr_days']                     = 'Gün';
$_LANG['vmr_reg_date']                 = 'Kayıt';
$_LANG['vmr_due_date']                 = 'Bitiş';
$_LANG['vmr_renewal_price']            = 'Yenileme Bedeli';
$_LANG['vmr_go_to_invoice']            = 'Faturaya Git';

$_LANG['vmr_quick_pass_title']         = 'Root Parolasını Güncelle';
$_LANG['vmr_quick_pass_desc']          = 'QEMU Ajanı ile doğrudan parola değişimi';
$_LANG['vmr_quick_reinstall_title']    = 'İşletim Sistemi Yeniden Kur';
$_LANG['vmr_quick_reinstall_desc']     = 'Diski sıfırlayıp temiz OS yükleyin';

$_LANG['vmr_hourly']                   = 'Saatlik';
$_LANG['vmr_daily']                    = 'Günlük';
$_LANG['vmr_weekly']                   = 'Haftalık';
$_LANG['vmr_cpu_usage']                = 'CPU Kullanımı';
$_LANG['vmr_ram_usage']                = 'RAM Kullanımı';
$_LANG['vmr_net_traffic']              = 'Ağ Trafiği (I/O)';
$_LANG['vmr_disk_io']                  = 'Disk Okuma/Yazma';

$_LANG['vmr_backups_title']            = 'Sunucu Yedekleri & Snapshot';
$_LANG['vmr_backups_desc']             = 'VMRobot ve Proxmox otomatik yedekleme kayıtları';
$_LANG['vmr_create_backup_btn']        = 'Anlık Yedek Al';
$_LANG['vmr_backup_target']            = 'Hedef / Depo';
$_LANG['vmr_backup_type']              = 'Tür';
$_LANG['vmr_backup_size']              = 'Boyut';
$_LANG['vmr_backup_date']              = 'Tarih';
$_LANG['vmr_backup_status']            = 'Durum';
$_LANG['vmr_backup_actions']           = 'İşlemler';
$_LANG['vmr_backup_completed']         = 'Tamamlandı';
$_LANG['vmr_backup_restore_btn']       = 'Geri Yükle';
$_LANG['vmr_backup_delete_btn']        = 'Sil';
$_LANG['vmr_no_backups_found']         = 'Bu sunucu için henüz yedek kaydı bulunamadı.';

$_LANG['vmr_snapshots_title']          = 'Anlık Görüntü (Snapshot) Yönetimi';
$_LANG['vmr_snapshots_desc']           = 'Sunucunuzun anlık durumunu dondurarak kaydedin ve istediğinizde geri dönün.';
$_LANG['vmr_create_snapshot_btn']      = 'Yeni Snapshot Al';
$_LANG['vmr_snapshot_name']            = 'Snapshot Adı';
$_LANG['vmr_snapshot_desc_label']      = 'Açıklama (Opsiyonel)';
$_LANG['vmr_snapshot_ram_label']       = 'RAM Durumunu Dahil Et (Canlı durum, daha yavaş)';
$_LANG['vmr_snapshot_date']            = 'Oluşturulma Tarihi';
$_LANG['vmr_snapshot_rollback_btn']    = 'Geri Dön (Rollback)';
$_LANG['vmr_snapshot_delete_btn']      = 'Sil';
$_LANG['vmr_no_snapshots_found']       = 'Bu sunucu için henüz anlık görüntü (snapshot) kaydı bulunamadı.';

$_LANG['vmr_rdns_title']               = 'Reverse DNS (rDNS / PTR) Yönetimi';
$_LANG['vmr_rdns_desc']                = 'Sunucu IP adresinize ait PTR kaydını (örn: mail.alanadiniz.com) yapılandırın.';
$_LANG['vmr_rdns_ip']                  = 'IP Adresi';
$_LANG['vmr_rdns_ptr']                 = 'PTR Host Adı (FQDN)';
$_LANG['vmr_rdns_ptr_placeholder']     = 'örn: mail.alanadiniz.com';
$_LANG['vmr_rdns_update_btn']          = 'PTR Kaydını Güncelle';
$_LANG['vmr_rdns_not_assigned']        = 'Sunucuya henüz bir IP atanmadığı için rDNS yönetilemez.';

$_LANG['vmr_activity_title']           = 'İşlem Geçmişi & Günlükler';
$_LANG['vmr_activity_desc']            = 'Sunucu ve hesap üzerinde gerçekleştirilen son işlemler.';
$_LANG['vmr_activity_action']          = 'İşlem';
$_LANG['vmr_activity_details']         = 'Ayrıntı';
$_LANG['vmr_activity_ip']              = 'İstek IP';
$_LANG['vmr_activity_date']            = 'Tarih';
$_LANG['vmr_no_activity_found']        = 'Henüz kayıtlı bir işlem geçmişi bulunamadı.';

$_LANG['vmr_change_pass_title']        = 'Root Parolasını Değiştir';
$_LANG['vmr_change_pass_desc']         = 'Sunucu açıkken QEMU Guest Agent protokolü üzerinden anında kök parolasını günceller.';
$_LANG['vmr_new_password']             = 'Yeni Root Parolası';
$_LANG['vmr_new_pass_placeholder']     = 'En az 8 karakterli güçlü parola';
$_LANG['vmr_btn_update_pass']          = 'Parolayı Güncelle';

$_LANG['vmr_reinstall_title']          = 'İşletim Sistemi Yeniden Kur (Sıfırla)';
$_LANG['vmr_reinstall_warning']        = 'DİKKAT: Bu işlem sunucudaki TÜM verileri kalıcı olarak siler ve seçtiğiniz yeni işletim sistemini kurar.';
$_LANG['vmr_new_template']             = 'Yeni İşletim Sistemi Şablonu';
$_LANG['vmr_new_pass_opt']             = 'Yeni Root Parolası (Opsiyonel)';
$_LANG['vmr_new_pass_opt_placeholder'] = 'Boş bırakılırsa mevcut parola korunur';
$_LANG['vmr_btn_reinstall']            = 'Yeniden Kur (Tüm Verileri Sıfırla)';

$_LANG['vmr_msg_start']                = 'Sunucu başarıyla başlatıldı.';
$_LANG['vmr_msg_stop']                 = 'Sunucu anında zorla durduruldu.';
$_LANG['vmr_msg_reboot']               = 'Sunucu yeniden başlatıldı.';
$_LANG['vmr_msg_shutdown']             = 'Sunucu güvenli olarak kapatıldı.';
$_LANG['vmr_msg_pass_changed']         = 'Root parolası başarıyla güncellendi!';
$_LANG['vmr_msg_reinstalled']          = 'İşletim sistemi yeniden kurulum işlemi başlatıldı. Lütfen kurulumun tamamlanmasını bekleyin.';
$_LANG['vmr_msg_snapshot_created']     = 'Anlık görüntü (Snapshot) başarıyla oluşturuldu.';
$_LANG['vmr_msg_snapshot_rollbacked']  = 'Sunucu seçilen anlık görüntüye geri yüklendi. Sunucu kapalıysa Başlat düğmesini kullanabilirsiniz.';
$_LANG['vmr_msg_snapshot_deleted']     = 'Anlık görüntü (Snapshot) başarıyla silindi.';
$_LANG['vmr_msg_backup_created']       = 'Yedek alma işlemi başlatıldı.';
$_LANG['vmr_msg_backup_restored']      = 'Yedek geri yükleme işlemi başlatıldı. Tamamlanmasını sunucu durumundan takip edebilirsiniz.';
$_LANG['vmr_msg_backup_deleted']       = 'Yedek başarıyla silindi.';
$_LANG['vmr_msg_rdns_updated']         = 'Reverse DNS (PTR) kaydı başarıyla güncellendi.';
$_LANG['vmr_msg_schedule_run']         = 'Yedekleme zamanlayıcısı başarıyla çalıştırıldı.';
$_LANG['vmr_msg_target_refreshed']     = 'Yedek depolama hedefi başarıyla yenilendi.';
$_LANG['vmr_csrf_error']               = 'Güvenlik doğrulaması başarısız oldu (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.';

// Yedekleme Zamanlayıcıları & Depolama Hedefleri
$_LANG['vmr_backup_schedules_title']   = 'Otomatik Yedekleme Zamanlayıcıları';
$_LANG['vmr_backup_schedules_desc']    = 'Sunucunuz için tanımlanmış periyodik otomatik yedekleme görevleri.';
$_LANG['vmr_schedule_name']            = 'Görev Adı';
$_LANG['vmr_schedule_target']          = 'Hedef Depolama';
$_LANG['vmr_schedule_cron']            = 'Zamanlama (Cron)';
$_LANG['vmr_schedule_next']            = 'Sonraki Çalışma';
$_LANG['vmr_schedule_run_btn']         = 'Şimdi Çalıştır';
$_LANG['vmr_no_schedules_found']       = 'Aktif bir otomatik yedekleme zamanlayıcısı bulunmuyor.';
$_LANG['vmr_backup_targets_title']     = 'Yedek Depolama Hedefleri';
$_LANG['vmr_backup_targets_desc']      = 'Yedeklerin saklandığı yerel ve bulut depolama alanları.';
$_LANG['vmr_target_name']              = 'Depolama Adı';
$_LANG['vmr_target_type']              = 'Depolama Türü';
$_LANG['vmr_target_capacity']          = 'Kapasite / Durum';
$_LANG['vmr_target_refresh_btn']       = 'Hedefi Yenile';
$_LANG['vmr_select_backup_target']     = 'Yedek Depolama Alanı Seçin:';

// Çoklu IP & Ağ Yönetimi
$_LANG['vmr_ip_management_title']      = 'IP Adresleri ve Ağ Yapılandırması';
$_LANG['vmr_ip_management_desc']       = 'Sunucunuza tanımlı tüm IP adresleri ve ters DNS (PTR) kayıtları.';
$_LANG['vmr_ip_type']                  = 'IP Türü';
$_LANG['vmr_ip_type_primary']          = 'Birincil (Ana IP)';
$_LANG['vmr_ip_type_secondary']        = 'Ek IP';
$_LANG['vmr_ip_subnet']                = 'Alt Ağ / Maske';
$_LANG['vmr_ip_gateway']               = 'Ağ Geçidi (Gateway)';
$_LANG['vmr_ip_rdns_ptr']              = 'Reverse DNS (PTR)';
$_LANG['vmr_edit_ptr_btn']             = 'PTR Düzenle';

// Proxmox Altyapı Bilgileri
$_LANG['vmr_proxmox_specs_title']      = 'Proxmox Altyapı & Düğüm Bilgileri';
$_LANG['vmr_proxmox_node']             = 'Bağlı Proxmox Node';
$_LANG['vmr_proxmox_storage']          = 'Depolama Havuzu';
$_LANG['vmr_proxmox_bridge']           = 'Ağ Arayüzü (Bridge)';

$_LANG['vmr_confirm_start']            = 'Sunucu başlatılsın mı?';
$_LANG['vmr_confirm_restart']          = 'Sunucu yeniden başlatılsın mı?';
$_LANG['vmr_confirm_shutdown']         = 'Sunucu güvenli kapatılsın mı?';
$_LANG['vmr_confirm_stop']             = 'DİKKAT: Sunucu anında zorla durdurulacak! Devam edilsin mi?';
$_LANG['vmr_confirm_change_pass']      = 'Root parolası değiştirilsin mi?';
$_LANG['vmr_confirm_reinstall']        = '⚠️ UYARI: Sunucudaki TÜM veriler kalıcı olarak silinecek!\n\nİşleme devam etmek istediğinize emin misiniz?';
$_LANG['vmr_confirm_snapshot_rollback']= 'DİKKAT: Sunucu seçilen anlık görüntüye geri döndürülecektir. Snapshot sonrası yapılan tüm değişiklikler kaybolabilir! Sunucu kapanabilir; işlem bittikten sonra yeniden başlatmanız gerekebilir.\n\nDevam edilsin mi?';
$_LANG['vmr_confirm_snapshot_delete']  = 'Bu anlık görüntü silinsin mi?';
$_LANG['vmr_confirm_backup_restore']   = '⚠️ UYARI: Bu yedek geri yüklendiğinde sunucunuzdaki mevcut veriler yedeğin alındığı tarihteki durumuna dönecektir.\n\nDevam edilsin mi?';
$_LANG['vmr_confirm_backup_delete']    = 'Bu yedek kalıcı olarak silinsin mi?';
$_LANG['vmr_confirm_schedule_run']     = 'Bu yedekleme zamanlayıcısı şimdi çalıştırılsın mı?';
$_LANG['vmr_confirm_target_refresh']   = 'Bu yedek depolama hedefi yenilensin mi?';

// Ek UI ve Aktivite Metinleri
$_LANG['vmr_hours']                    = 'Sa';
$_LANG['vmr_minutes']                  = 'Dk';
$_LANG['vmr_seconds']                  = 'Sn';
$_LANG['vmr_chart_download']           = 'İndirme (Mb/s)';
$_LANG['vmr_chart_upload']             = 'Yükleme (Mb/s)';
$_LANG['vmr_snapshot_desc_placeholder']= 'örn: Güncelleme öncesi yedek';
$_LANG['vmr_not_defined']              = 'Tanımlanmadı';
$_LANG['vmr_loading_templates']        = 'İşletim sistemleri yükleniyor...';
$_LANG['vmr_no_targets_found']         = 'Tanımlı depolama hedefi bulunamadı.';
$_LANG['vmr_no_ips_found']             = 'Bu sunucuya atanmış IP adresi bulunamadı.';
$_LANG['vmr_status_success']           = 'Başarılı';
$_LANG['vmr_status_failed']            = 'Başarısız';
$_LANG['vmr_status_pending']           = 'İşleniyor';
$_LANG['vmr_processing']               = 'İşleniyor...';
$_LANG['vmr_connection_error']         = 'Bağlantı hatası: ';

// Canlı Güç Bildirimleri (AJAX Pending)
$_LANG['vmr_pending_start']            = 'Sunucu başlatma komutu iletiliyor, lütfen bekleyin...';
$_LANG['vmr_pending_reboot']           = 'Sunucu yeniden başlatma komutu iletiliyor, lütfen bekleyin...';
$_LANG['vmr_pending_shutdown']         = 'Sunucu güvenli kapatma komutu iletiliyor, lütfen bekleyin...';
$_LANG['vmr_pending_stop']             = 'Sunucu durdurma komutu iletiliyor, lütfen bekleyin...';
$_LANG['vmr_pending_general']          = 'İşlem iletiliyor, lütfen bekleyin...';

// v1.1.0 Erişim, Port ve Yedekleme Durumu Metinleri
$_LANG['vmr_connection_access']        = 'Bağlantı Yöntemi ve Port';
$_LANG['vmr_custom_port']              = 'Özel Port';
$_LANG['vmr_admin_password']           = 'Administrator Parolası';
$_LANG['vmr_app_access']               = 'Uygulama Erişim Adresi';
$_LANG['vmr_backup_addon_missing']     = 'Yedekleme özelliği bu hizmet için etkin değil. Detaylı bilgi için destek ekibimizle iletişime geçebilirsiniz.';
$_LANG['vmr_backup_addon_expired']     = 'Yedekleme hizmeti şu anda geçici olarak kullanılamıyor. Lütfen destek ekibimizle iletişime geçin.';
$_LANG['vmr_backup_token_forbidden']   = 'Yedekleme işlemleri şu anda yetki nedeniyle kullanılamıyor. Lütfen destek ekibimizle iletişime geçin.';
$_LANG['vmr_backup_storage_unavailable']= 'Yedekleme deposuna şu anda ulaşılamıyor. Lütfen kısa süre sonra tekrar deneyin.';
$_LANG['vmr_backup_target_unconfigured']= 'Bu ürün için yedekleme hedefi tanımlanmamış; yeni yedek oluşturulamaz.';
$_LANG['vmr_rdp_ready_wait']           = 'Sunucu açılıyor; Windows Uzak Masaüstü (RDP) erişiminin hazır olması bekleniyor...';
