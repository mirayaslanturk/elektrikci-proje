# ⚡ YENİGÜN ELEKTRİK - Kurumsal Web Uygulaması

Bu proje, statik HTML/Bootstrap yapısındaki kurumsal elektrik hizmetleri web sitesinin **Laravel (MVC)** mimarisine taşınması amacıyla geliştirilmiştir.

## 🚀 Özellikler ve Mimari Yapı

* **MVC Mimarisi:** Rotalar (`routes/web.php`), kontrolcüler (`TeklifController`) ve görünümler (`resources/views`) birbirinden ayrılmıştır.
* **Blade Şablon Motoru:** Tüm sayfalarda ortak kullanılan üst menü ve alt bilgi alanları `layouts/app.blade.php` ana şablonu üzerinden yönetilmektedir.
* **Veritabanı Entegrasyonu (Eloquent ORM):** "Teklif Al" ve "İletişim" formlarından gönderilen müşteri talepleri doğrulama (`validate`) işleminden geçirilerek MySQL veritabanındaki `teklifler` tablosuna kaydedilmektedir.
* **Responsive Tasarım:** Bootstrap 5 ve Font Awesome ikon seti ile tüm cihazlara uyumlu modern arayüz.

## 📂 Sayfalar

* **Ana Sayfa (`/`):** Hizmet özetleri ve kurumsal tanıtım.
* **Hakkımızda (`/hakkimizda`):** Firma geçmişi ve misyon/vizyon bilgileri.
* **Hizmetler (`/hizmetler`):** Sunulan elektrik tesisat, bakım ve arıza hizmetleri.
* **Projeler (`/projeler`):** Tamamlanan saha uygulamaları ve referanslar.
* **Blog (`/blog`):** Elektrik güvenliği ve enerji tasarrufu üzerine bilgilendirici içerikler.
* **İletişim (`/iletisim`):** İletişim bilgileri, konum haritası ve mesaj gönderme formu.
* **Teklif Al (`/teklif-al`):** Hizmet türü seçilerek detaylı fiyat teklifi talep etme formu.

## 🛠️ Kurulum Adımları

Projeyi yerel ortamınızda çalıştırmak için:

1. Repoyu klonlayın:
   ```bash
   git clone [https://github.com/mirayaslanturk/elektrikci-proje.git](https://github.com/mirayaslanturk/elektrikci-proje.git)
