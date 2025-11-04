# 🏭 Depo Yönetim API (Laravel Test Projesi)

Bu proje, **Laravel 12** tabanlı örnek bir **depo yönetim sistemi API’sidir.**  
Amaç, stok yönetimi, ürün talepleri, depolar arası transferler ve JWT tabanlı kimlik doğrulama süreçlerini örnek bir mimari üzerinde göstermektir.  
Ayrıca proje, **otomatik API dokümantasyonu (rakutentech/laravel-request-docs)** desteğiyle birlikte gelir.

---

## 🚀 Özellikler

- 🔐 **JWT Authentication** (Tymon JWT Auth)
- 🏪 **Depolar arası stok transferi**
- 📦 **Ürün talepleri oluşturma ve onay süreci**
- 🧱 **Eloquent ORM ile ilişkisel yapı**
- 📘 **Otomatik API dokümantasyonu**  
  (`rakutentech/laravel-request-docs` paketi ile `api.json` dosyası oluşturur)
- 🧾 **Swagger/OpenAPI export desteği**
- 🧰 **Katmanlı yapı (Repository + Service Pattern)**

---

## 🧩 Teknolojiler

| Katman | Teknoloji / Paket |
|--------|--------------------|
| Framework | Laravel 12 |
| Auth | `tymon/jwt-auth` |
| ORM | Eloquent |
| Log | `spatie/laravel-http-logger` |
| Docs | `rakutentech/laravel-request-docs` |
| PHP | ^8.3 |
| Database | MySQL |

---

## ⚙️ Kurulum

### 1️⃣ Depoyu klonla
```bash
git clone https://github.com/<kullanici-adin>/depo-yonetim-test.git
cd depo-yonetim-test
2️⃣ Bağımlılıkları yükle
bash
Kodu kopyala
composer install
3️⃣ Ortam dosyasını ayarla
bash
Kodu kopyala
cp .env.example .env
php artisan key:generate
.env içinde veritabanı ayarlarını yap:

env
Kodu kopyala
DB_DATABASE=depo
DB_USERNAME=root
DB_PASSWORD=
4️⃣ JWT Secret oluştur
bash
Kodu kopyala
php artisan jwt:secret
5️⃣ Migrasyonları çalıştır
bash
Kodu kopyala
php artisan migrate
6️⃣ Sunucuyu başlat
bash
Kodu kopyala
php artisan serve
Artık API şu adreste çalışır:
http://127.0.0.1:8000

🧾 API Dokümantasyonu
🔹 Otomatik oluşturma
bash
Kodu kopyala
php artisan laravel-request-docs:export
Bu komut api.json dosyasını üretir:
📁 C:\xampp\htdocs\depo-yönetim\api.json

🔹 Swagger’da görüntüleme
https://editor.swagger.io adresine git

api.json dosyasını içe aktar

Tüm endpoint’leri (ör. /api/products, /api/stocks/attempt-purchase, /api/v1/auth/login) görsel arayüzde test et

🔐 Kimlik Doğrulama (JWT)
Login endpoint:

bash
Kodu kopyala
POST /api/v1/auth/login
Body:

json
Kodu kopyala
{
  "email": "user@example.com",
  "password": "secret"
}
Response:

json
Kodu kopyala
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGci..."
}
Yetkili isteklerde Header:

makefile
Kodu kopyala
Authorization: Bearer <token>
🧠 Mimari Yapı
Kodu kopyala
app/
 ┣ Repositories/
 ┃ ┣ Interfaces/
 ┃ ┗ Eloquent/
 ┣ Services/
 ┃ ┣ Interfaces/
 ┃ ┗ Implementations/
 ┣ Models/
 ┣ Http/
 ┃ ┣ Controllers/
 ┃ ┗ Requests/
Repository: Veritabanı işlemlerini soyutlar

Service: İş kuralları ve transaction yönetimi

Controller: HTTP endpoint’lerini yönetir

Eloquent ORM: Model ilişkilerini yönetir (belongsTo, hasMany, pivot)

🧩 Örnek Akış
Ürün Talebi Oluşturma:

bash
Kodu kopyala
POST /api/product-requests
{
  "product_id": 12,
  "from_warehouse_id": 2,
  "quantity": 5
}
Merkez tarafından onaylama:

bash
Kodu kopyala
PUT /api/product-requests/{id}/approve
Bu işlem merkez stoğundan düşer ve ilgili depoya aktarır.

🧱 Geliştirici Bilgisi
👩‍💻 Geliştirici:
Esma Polat
