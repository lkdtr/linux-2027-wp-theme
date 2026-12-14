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
