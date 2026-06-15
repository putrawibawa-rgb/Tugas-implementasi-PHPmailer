<?php

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['tombol_daftar'])) {
    
    $nama  = $_POST['nama_user'];
    $email = $_POST['email_user'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        $mail->Username   = 'putrawibawa5566@gmail.com'; 
        $mail->Password   = 'dwyr uhbs ezls bbyl'; 
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('putrawibawa5566@gmail.com', 'Sistem Registrasi Kampus');
        $mail->addAddress($email, $nama); 

        $mail->isHTML(true);
        $mail->Subject = 'Konfirmasi Pendaftaran Akun';
        $mail->Body    = "Halo Selamat, <b>" . $nama . "</b>!<br>Anda telah berhasil terdaftar dan resmi menjadi mahasiswa kampus kami.";

        $mail->send();
        
        echo "<h3>Registrasi Berhasil!</h3>";
        echo "Email konfirmasi telah sukses dikirim ke: " . $email;

    } catch (Exception $e) {
        echo "Gagal mengirim email. Error: {$mail->ErrorInfo}";
    }

} else {
    header("Location: index.php");
    exit();
}