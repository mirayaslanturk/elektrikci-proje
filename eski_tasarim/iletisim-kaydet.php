<?php
// Hata raporlamayı açtık burada 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$dbname = "elektrikci_db";
$username = "root";
$password = "";

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad_soyad = trim($_POST['ad_soyad'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $mesaj = trim($_POST['mesaj'] ?? '');

    if (!empty($ad_soyad) && !empty($telefon) && !empty($mesaj)) {
        try {
            $sorgu = $db->prepare("INSERT INTO teklifler (ad_soyad, telefon, detay) VALUES (?, ?, ?)");
            $ekle = $sorgu->execute([$ad_soyad, $telefon, $mesaj]);

            if ($ekle) {
                echo "<script>alert('Mesajınız başarıyla gönderildi!'); window.location.href='iletisim.html';</script>";
                exit;
            }
        } catch (PDOException $ex) {
            echo "Kayıt sırasında hata oluştu: " . $ex->getMessage();
        }
    } else {
        echo "<script>alert('Lütfen tüm alanları doldurun!'); window.location.href='iletisim.html';</script>";
    }
}
?>