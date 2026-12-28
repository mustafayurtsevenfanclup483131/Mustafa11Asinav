# Kod Günlüğü

Laravel 12 ile geliştirilmiş, teknoloji odaklı blog ve yönetim paneli.

## Kurulum

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

SQLite kullanmak için `.env` dosyasına `DB_CONNECTION=sqlite` yazın ve `database/database.sqlite` dosyasını oluşturun.

## Demo hesapları

| Rol | E-posta | Parola |
|---|---|---|
| Yönetici | admin@gmail.com | 1234 |
| Editör | editor@kodgunlugu.test | Editor123! |
| Kullanıcı | user@kodgunlugu.test | User123! |

## Özellikler

Yönetici ve editör paneli, rol bazlı erişim, yazı/kategori/etiket/yorum modelleri, CRUD, kullanıcı kayıt/giriş, canlı arama, RSS beslemesi, bakım modu, tarayıcı bildirimi ve Türkçe arayüz vardır.

Bakım modunu açmak için `.env` dosyasındaki `MAINTENANCE_MODE=true` kullanın.
