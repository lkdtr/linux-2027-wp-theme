# LKD Modern (linux.org.tr)

Klasik (PHP) WordPress teması. Sayfa adresleri (permalink) değişmez; yalnızca görünüm yenilenir.

- Koyu mod (`prefers-color-scheme`), mobil menü, erişilebilirlik (skip link, odak halkaları)
- Ana sayfa: karşılama + hızlı bağlantılar + **Dağıtım Seçme Kılavuzu** (Dağıtımlar Kılavuzu'ndaki 4 ölçüte göre: Kullanım Amacı, Sürüm Modeli, Paket Yönetimi, Sistem Yönetimi; sonuç kartları profil sayfasına gider)
- Duyuru listesi kaydı ve Google özel arama kutusu alt bilgide (eski temadaki davranış korunur)
- Menü konumları `menu`, `menu_en`; widget alanları `sidebar-1`, `sidebar-2`, `header-banner`
- Sayfa şablonları: News, Arşivler, Bağlantılar
- Customizer: Görünüm → Özelleştir → LKD Modern

Dağıtım verisi: `functions.php` içinde `lkd_distros()`; yeni dağıtım eklemek için bir satır yeterli.
Kurulum: klasörü `wp-content/themes/linux-wp-theme` olarak kopyalayın (eskisinin yerine geçer).

## AMP desteği

Tema, resmî [AMP eklentisi](https://wordpress.org/plugins/amp/) ile "eşleştirilmiş" (paired) modda çalışır: normal sayfalar değişmez, her sayfanın `?amp=1` karşılığı bu tema ile sunulur.

- Eklentiyi kurup etkinleştirin; Ayarlar → AMP bölümünde şablon modu "Transitional" (Geçişli) seçili olmalıdır (tema bunu destekler olarak bildirir).
- AMP'de özel JS çalışmadığı için mobil menü düğmesi ve alt menü okları eklenti tarafından üretilir; `theme.js` ve dağıtım seçme `finder.js` AMP'de yüklenmez.
- AMP sürümünde dağıtım seçme kılavuzu yerine Dağıtımlar Kılavuzu bağlantısı, duyuru kayıt formu yerine normal sayfaya bağlantı, reklam iframe'i yerine boşluk gösterilir.
- Eklenti yoksa tema her zamanki gibi çalışır (`lkd_is_amp()` false döner).
