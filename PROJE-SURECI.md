# Kod Günlüğü — Proje Süreci

## Konu ve site adı

Blog konusu teknoloji; site adı **Kod Günlüğü**.

## Geliştirme adımları

1. Temel Laravel projesi kuruldu ve Laravel 12, PHP 8.3 ve SQLite ortamı hazırlandı.
2. Blog örneğinin temel site, içerik, kullanıcı, yönetim, yorum ve bakım özellikleri incelenerek kavramsal özellik listesi çıkarıldı.
3. Kullanıcı, yazı, kategori, yorum, etiket ve rol modeli tasarlandı.
4. Migration, model ilişkileri, seeder ve örnek teknoloji içerikleri oluşturuldu.
5. Kullanıcı tarafı şablonları özgün tipografi ve düzen ile tasarlandı.
6. Yönetim paneli için yazı CRUD, rol bazlı yetkilendirme ve dashboard eklenmiştir.
7. Canlı arama, RSS, kayıt/giriş, yorumlar, bakım modu ve tarayıcı bildirimi entegrasyonları yapıldı.
8. Veritabanı dışa aktarılmış ve kurulum belgeleri hazırlanmıştır.

## Hiyerarşi ve roller

- `/`: keşif ana sayfası ve canlı arama
- `/yazi/{slug}`: yazı detayı ve yorumlar
- `/arama`: arama sonuçları
- `/rss`: RSS beslemesi
- `/giris`, `/kayit`: kimlik işlemleri
- `/admin`: yönetici/editör dashboard'u
- `/admin/posts`: yazı yönetimi

Roller: misafir içerik okuyabilir; kullanıcı yorum gönderebilir; editör ve yönetici paneline erişebilir; yönetici tüm yazı işlemlerini yapabilir.

## Temel projeden çıkartılan özellikler

- Kullanıcı ve yönetim tarafı
- Yazı, kategori, etiket ve yorum yönetimi
- Kullanıcı kayıt/giriş/çıkış akışı
- Rol ve yetki ayrımı
- Admin dashboard ve yazı CRUD
- Seeder ile örnek veri
- RSS beslemesi
- Bakım modu
- Bildirim mekanizması
- Responsive Türkçe arayüz

## Ek özellik havuzu

- **12 — Canlı arama (2 puan):** Yazı yazıldıkça AJAX istekleriyle öneriler sunulur.

Ek özellik toplamı: 2 puan.

## Kendi özellikler

Bu sürümde listede olmayan özel özellik eklenmemiştir.
