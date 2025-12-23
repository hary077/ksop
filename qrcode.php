<?php
include "phpqrcode/qrlib.php";

// Link menuju form buku tamu (ubah sesuai domain/localhost kamu)
$link = "https://c4dd11abf773.ngrok-free.app/buku_tamu/welcome.php";

QRcode::png($link);
?>
