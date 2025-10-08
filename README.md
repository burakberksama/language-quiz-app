# 🎓 Dil Öğrenme Quiz Uygulaması

Bu proje, kullanıcıların farklı bölümlerden quiz'lere katılarak dil öğrenmesini sağlayan bir web uygulamasıdır.

## 🛠️ Teknolojiler

### Backend
- Laravel 11
- PHP 8.2
- MySQL
- RESTful API

### Frontend
- React 18
- Vite
- Axios
- CSS3

## 📁 Proje Yapısı
quiz-app/
├── backend/ # Laravel API
│ ├── app/
│ │ ├── Models/
│ │ └── Http/Controllers/API/
│ ├── database/
│ │ ├── migrations/
│ │ └── seeders/
│ └── routes/api.php
└── frontend/ # React App
└── src/
├── App.jsx
└── App.css

## 🚀 Kurulum

### Gereksinimler
- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL

### Backend Kurulumu

```
cd backend

# Bağımlılıkları kur
composer install

# .env dosyasını oluştur
cp .env.example .env

# Uygulama anahtarı oluştur
php artisan key:generate

# Database oluştur (MySQL)
# Database adı: quiz_app

# .env dosyasında database ayarlarını yap
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_app
DB_USERNAME=root
DB_PASSWORD=

# Migration'ları çalıştır
php artisan migrate

# Test verilerini ekle
php artisan db:seed

# Sunucuyu başlat
php artisan serve

`````
### Frontend Kurulumu

```
cd frontend

# Bağımlılıkları kur
npm install

# Geliştirme sunucusunu başlat
npm run dev
```

📡 API Endpoint'leri

GET /api/sections - Tüm bölümleri listele
GET /api/sections/{id} - Bölüm detayı (sorular + cevaplar)
POST /api/questions/{id}/check-answer - Cevap kontrolü

🎯 Özellikler
✅ Bölüm bazında quiz sistemi
✅ Çoktan seçmeli sorular
✅ Anlık geri bildirim (doğru/yanlış)
✅ İlerleme takibi
✅ Responsive tasarım
✅ RESTful API mimarisi
✅ MVC yapısı

📸 Ekran Görüntüleri

Ana Sayfa - Bölüm Listesi
Kullanıcı farklı bölümler arasından seçim yapabilir.
<img width="1912" height="939" alt="image" src="https://github.com/user-attachments/assets/cd7f9573-df75-4b8e-83db-a1d491cada62" />

Quiz Sayfası
Sorular ve cevap seçenekleri görüntülenir.
<img width="1916" height="936" alt="image" src="https://github.com/user-attachments/assets/45f02d36-fd9a-4452-85cf-2ddd0d408bbb" />

Geri Bildirim
Doğru veya yanlış cevap hakkında anında bilgi verilir.
<img width="1910" height="940" alt="image" src="https://github.com/user-attachments/assets/3a52f9fe-3813-43b1-9322-3afb800ef4d7" />

Sonuç Ekranı
Kullanıcının doğru ve yanlış cevaplarına göre detaylı sonuç ekranında bilgilendirme yapılır.
<img width="1910" height="933" alt="image" src="https://github.com/user-attachments/assets/a433caa2-2a72-4280-8183-e50a16892a38" />


🔧 Geliştirme Notları
Backend: Laravel 11 ile modern PHP pratikleri uygulandı
Frontend: React Hooks (useState, useEffect) kullanıldı
CORS yapılandırması frontend-backend iletişimi için ayarlandı
Database ilişkileri: sections → questions → answers (one-to-many)

👨‍💻 Geliştirici

BURAK BERK ŞAMA

Proje, teknik değerlendirme amacıyla geliştirilmiştir.
