# Yazılım Şirketi İş Akışı Yönetimi

Web Tabanlı Programlama dersi dönem projesi. PHP ve MySQL kullanılarak geliştirilmiş, bir yazılım şirketinin çalışan ve görev yönetimini sağlayan web uygulaması.

## Özellikler

- Kullanıcı kaydı ve şifreli giriş (password_hash / session)
- Çalışan yönetimi: ekleme, listeleme, düzenleme, silme
- Görev yönetimi: oluşturma, birden fazla çalışana atama, durum/öncelik takibi, düzenleme, silme
- Responsive, dark-theme arayüz (özel CSS — Inter font, glass morphism)

## Ekran Görüntüleri

### Giriş Sayfası
![Giriş Sayfası](Ekran%20görüntüsü%202026-06-10%20204948.png)

### Dashboard
![Dashboard](Ekran%20görüntüsü%202026-06-10%20205016.png)

## Video

[▶ Uygulama Tanıtım Videosu](https://drive.google.com/file/d/1xIMBPWuDwzl1r6Mh4YCEAI4_nBf9gqy7/view?usp=sharing)

## Teknolojiler

- PHP (yalın, framework kullanılmadı)
- MySQL / MariaDB
- HTML, CSS (özel — Bootstrap kullanılmadı)
- JavaScript (fetch API ile AJAX)

## Kurulum

1. `database.sql` dosyasını phpMyAdmin ile import edin
2. `config/database.php` içindeki bağlantı bilgilerini güncelleyin
3. Dosyaları sunucuya yükleyin
4. `login.php` üzerinden kayıt olup giriş yapın

## Proje Yapısı

```
├── api/              # CRUD endpoint'leri (JSON)
├── assets/css/       # Stil dosyaları
├── config/           # Veritabanı bağlantısı
├── models/           # PHP sınıfları (User, Calisan, Gorev, Departman, GorevAtama)
├── index.php         # Dashboard
├── login.php         # Giriş
├── register.php      # Kayıt
├── employees.php     # Çalışan yönetimi
├── tasks.php         # Görev atama
└── database.sql      # Veritabanı şeması
```
