<?php
set_time_limit(0);
ini_set('memory_limit', '512M');

// --- HANGİ MAİLDEN BAŞLASIN? ---
$start_from = 1; 

// --- BAĞLANTI BİLGİLERİ ---
$yandex_user = 'info@deneme.com';
$yandex_pass = 'app_pass'; // Yandex'ten alınan uygulama şifresi
$yandex_host = '{imap.yandex.com:993/imap/ssl}INBOX'; // Sadece Gelen Kutusu için

$cpanel_user = 'info@deneme.com';
$cpanel_pass = 'Mail Pass';
$cpanel_host = '{localhost:143/notls}INBOX'; // cPanel içi yerel bağlantı

echo "Yandex'e bağlanılıyor...<br>";
$yandex_stream = imap_open($yandex_host, $yandex_user, $yandex_pass);
if (!$yandex_stream) { die("Yandex bağlantı hatası: " . imap_last_error()); }

echo "cPanel yerel mail sunucusuna bağlanılıyor...<br>";
$cpanel_stream = imap_open($cpanel_host, $cpanel_user, $cpanel_pass);
if (!$cpanel_stream) { imap_close($yandex_stream); die("cPanel bağlantı hatası: " . imap_last_error()); }

$msg_count = imap_num_msg($yandex_stream);
echo "Toplam {$msg_count} adet mail bulundu. Taşımaya {$start_from}. mailden başlanıyor...<br><br>";

// Döngüyü belirlenen sayıdan başlatıyoruz
for ($i = $start_from; $i <= $msg_count; $i++) {
    $raw_email = imap_fetchheader($yandex_stream, $i) . imap_body($yandex_stream, $i);
    $header_info = imap_headerinfo($yandex_stream, $i);
    $mail_date = isset($header_info->MailDate) ? $header_info->MailDate : date("r");

    $status = imap_append($cpanel_stream, $cpanel_host, $raw_email);

    if ($status) {
        echo "Mail {$i} başarıyla taşındı. (Tarih: {$mail_date})<br>";
    } else {
        echo "Mail {$i} taşınırken HATA oluştu!<br>";
    }
    
    flush();
    ob_flush();
}

imap_close($yandex_stream);
imap_close($cpanel_stream);
echo "<br><b>Taşıma işlemi tamamlandı!</b>";
?>
