# Nükleer Tıp Seminer Takip Sistemi

Bu proje, Web Tabanlı Programlama dersi için **PHP, MySQL/MariaDB, HTML ve Bootstrap** kullanılarak geliştirilmiş yalın PHP tabanlı bir web uygulamasıdır. Uygulama; kullanıcı kaydı, şifreli giriş, oturum açma/kapama ve kullanıcıya ait seminer kayıtları üzerinde CRUD işlemleri yapar.

## Proje Konusu

Nükleer tıp alanında hazırlanacak seminerleri takip etmek için bir yönetim sistemi geliştirilmiştir. Kullanıcılar sisteme kayıt olduktan sonra kendi seminer kayıtlarını ekleyebilir, listeleyebilir, düzenleyebilir ve silebilir.

## Özellikler

- Kullanıcı kaydı
- `password_hash()` ile hash'lenmiş şifre saklama
- `password_verify()` ile güvenli giriş kontrolü
- `$_SESSION` ile oturum yönetimi
- Kullanıcıya özel seminer kayıtları
- Seminer ekleme, listeleme, düzenleme ve silme
- Bootstrap 5 ile responsive arayüz
- PDO ve prepared statement kullanımı
- Basit CSRF token kontrolü
- Harici PHP framework/kütüphane kullanılmamıştır
- `.htaccess` dosyası kullanılmamıştır

## Kullanılan Teknolojiler

- PHP 8+
- MySQL / MariaDB
- HTML5
- Bootstrap 5
- CSS

## Veritabanı Tabloları

Projede iki ana tablo vardır:

1. `users`: Kullanıcı kayıtlarını tutar.
2. `seminars`: Kullanıcıların seminer kayıtlarını tutar.

`seminars.user_id` alanı ile her seminer kaydı ilgili kullanıcıya bağlanır.

## Kurulum

### 1. Dosyaları sunucu klasörüne alın

XAMPP kullanıyorsanız proje klasörünü şu dizine kopyalayın:

```text
C:\xampp\htdocs\php_mysql_seminer_takip
```

### 2. Veritabanını oluşturun

MySQL Workbench veya phpMyAdmin üzerinden `database.sql` dosyasını içe aktarın.

Bu dosya `seminer_takip` isimli veritabanını ve gerekli tabloları oluşturur.

### 3. Veritabanı bağlantısını düzenleyin config/database.php dosyasındaki bilgileri kendi ortamınıza göre güncelleyin:

```php
$host = 'localhost';
$dbname = 'seminer_takip';
$username = 'root';
$password = '';
```
Hosting ortamına yüklerken bu değerleri size verilen hosting veritabanı bilgileriyle değiştirmeyi unutmayın.


### 4. Uygulamayı açın

Lokal kullanım için tarayıcıdan şu adrese gidin:

http://localhost/php_mysql_seminer_takip/index.php

Önce kayıt olun, ardından giriş yaparak seminer kayıtlarınızı yönetebilirsiniz.

## Ekran Görüntüleri

### Giriş Ekranı
![Giriş Ekranı](php_mysql_seminer_takip/assets/screenshots/GİRİŞ.png)

### Kayıt Ekranı
![Kayıt Ekranı](php_mysql_seminer_takip/assets/screenshots/KAYIT.png)

### Seminer Kayıtları
![Seminer Kayıtları](php_mysql_seminer_takip/assets/screenshots/SEMİNER_KAYITLARI.png)

### Seminer Ekleme Ekranı
![Seminer Ekleme Ekranı](php_mysql_seminer_takip/assets/screenshots/SEMİNER_EKLE.png)


## Video Anlatım Bağlantısı

Youtube Video Linki: https://youtu.be/gkK86VGqWfI

## Yapay Zeka Kullanımı

Bu proje hazırlanırken yapay zeka aracından yardım alınmıştır. İlgili sohbet özeti `AI.md` dosyasında markdown formatında verilmiştir.

## Güvenlik Notları

- Şifreler veritabanına açık metin olarak kaydedilmez.
- Oturum kontrolü düz çerezler yerine PHP session sistemi ile yapılır.
- SQL işlemlerinde prepared statement kullanılmıştır.
- Her kullanıcı yalnızca kendi seminer kayıtlarını görebilir, düzenleyebilir ve silebilir.
- Hosting bilgileri veya özel şifreler GitHub reposuna yüklenmemelidir.
