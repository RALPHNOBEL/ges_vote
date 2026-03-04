<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// chemins vers PHPMailer
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

class Send_mail {

    public function sendmail($to, $subject, $body) {

        $mail = new PHPMailer(true);

        try {
            // CONFIG SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;

            // ⚠️ REMPLIS ICI
            $mail->Username   = 'ralphloicnobel@gmail.com';
            $mail->Password   = 'uupu hywe feey qqrb';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // EXPÉDITEUR
            $mail->setFrom('ralphloic@gmail.com', 'Systeme de Vote');
            $mail->addAddress($to);

            // CONTENU
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            // ENVOI
            return $mail->send();

        } catch (Exception $e) {
            // utile en debug
            // error_log($mail->ErrorInfo);
            return false;
        }
    }
}
