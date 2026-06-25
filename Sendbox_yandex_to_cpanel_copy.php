<?php
set_time_limit(0);
ini_set('memory_limit', '512M');

// ==========================================
// 1. BAĞLANTI BİLGİLERİ (Burayı Doldurman Yeterli)
// ==========================================
$email_adresi    = 'info@domain.com';         // Hem Yandex hem cPanel için ortak mail adresi
$yandex_password = 'yandex_uygulama_sifresi'; // Bir önceki kodda çalışan Yandex Uygulama Şifresi
$cpanel_password = 'cpanel_mail_sifresi';     // cPanel'de açtığın yeni mailin şifresi

// Hangi mailden başlasın? (Gönderilenler için en baştan başlayacağımızdan 1 kalmalı)
$start_from = 1; 

// ==========================================
// 2. KLASÖR YOLLARININ AYARLANMASI
// ==========================================
// Yandex Gönderilenler yolu
$yandex_host = '{imap.yandex.com:993/imap/ssl/novalidate-cert}Sent'; 

// cPanel Gönderilenler yolu
$cpanel_host = '{localhost:143/notls}INBOX.Sent'; 

// ==========================================
// 3. BAĞLANTILARIN KURULMASI
// ==========================================
echo "Yandex Gönderilenler klasörüne bağlanılıyor...<br>";
$yandex_stream = imap_open($yandex_host, $email_adresi, $yandex_password);

if (!$yandex_stream) { 
    die("Yandex Gönderilenler bağlantı hatası! Klasör adı 'Sent' olmayabilir. Hata: " . imap_last_error()); 
}

echo "cPanel Gönderilenler klasörüne bağlanılıyor...<br>";
$cpanel_stream = imap_open($cpanel_host, $email_adresi, $cpanel_password);

if (!$cpanel_stream) { 
    imap_close($yandex_stream); 
    die("cPanel Gönderilenler bağlantı hatası! Klasör adı 'INBOX.Sent' olmayabilir. Hata: " . imap_last_error()); 
}

// ==========================================
// 4. TAŞIMA DÖNGÜSÜ
// ==========================================
$msg_count = imap_num_msg($yandex_stream);
echo "Toplam {$msg_count} adet gönderilen mail bulundu. Taşımaya başlanıyor...<br><br>";

for ($i = $start_from; $i <= $msg_count; $i++) {
    // Mailin ham halini ekleriyle birlikte çekiyoruz
    $raw_email = imap_fetchheader($yandex_stream, $i) . imap_body($yandex_stream, $i);
    
    // Orijinal mail tarihini korumak için alıyoruz
    $header_info = imap_headerinfo($yandex_stream, $i);
    $mail_date = isset($header_info->MailDate) ? $header_info->MailDate : date("r");

    // cPanel'in Gönderilenler klasörüne yazma işlemi
    $status = imap_append($cpanel_stream, $cpanel_host, $raw_email);

    if ($status) {
        echo "Gönderilen Mail {$i} başarıyla taşındı. (Tarih: {$mail_date})<br>";
    } else {
        echo "Gönderilen Mail {$i} taşınırken HATA oluştu!<br>";
    }
    
    // Tarayıcı akışını anlık göstermek için tamponu boşaltıyoruz
    flush();
    ob_flush();
}

// Bağlantıları güvenli bir şekilde kapatıyoruz
imap_close($yandex_stream);
imap_close($cpanel_stream);
echo "<br><b>Gönderilen maillerin taşıma işlemi başarıyla tamamlandı!</b>";
?>