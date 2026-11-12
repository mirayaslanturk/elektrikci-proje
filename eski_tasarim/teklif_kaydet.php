<?php
// Hata ayıklama için hata gösterimini açtık 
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
    $hizmet_turu = trim($_POST['hizmet_turu'] ?? '');
    $detay = trim($_POST['detay'] ?? '');

    if (!empty($ad_soyad) && !empty($telefon) && !empty($hizmet_turu) && !empty($detay)) {
        try {
            // Tablomuzdaki 4 sütuna veri gönderiyoruz
            $sorgu = $db->prepare("INSERT INTO teklifler (ad_soyad, telefon, hizmet_turu, detay) VALUES (?, ?, ?, ?)");
            $ekle = $sorgu->execute([$ad_soyad, $telefon, $hizmet_turu, $detay]);

            if ($ekle) {
                echo "<script>alert('Teklif talebiniz başarıyla alındı! En kısa sürede size dönüş yapacağız.'); window.location.href='teklif-al.html';</script>";
                exit;
            }
        } catch (PDOException $ex) {
            echo "Kayıt sırasında hata oluştu: " . $ex->getMessage();
        }
    } else {
        echo "<script>alert('Lütfen tüm alanları eksiksiz doldurun!'); window.location.href='teklif-al.html';</script>";
    }
}
?>