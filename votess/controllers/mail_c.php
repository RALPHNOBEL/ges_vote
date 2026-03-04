<?php
require_once __DIR__ . '/../lib/Send_mail.php';

$info = null;
$class = null;
$emailValue = '';
$subjectValue = '';
$messageValue = '';

if (isset($_POST['send'])) {
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $emailValue = $email;
    $subjectValue = $subject;
    $messageValue = $message;

    if ($email === '') {
        $class = 'danger';
        $info = 'Adresse email requise';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $class = 'danger';
        $info = 'Adresse email invalide';
    } elseif ($subject === '') {
        $class = 'danger';
        $info = 'Sujet requis';
    } elseif ($message === '') {
        $class = 'danger';
        $info = 'Message requis';
    } else {
        $mailer = new Send_mail();
        $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        $body = "<p>Bonjour,</p><p>{$safeMessage}</p>";
        $sent = $mailer->Sendmail($email, $subject, $body);

        $class = $sent ? 'succes' : 'danger';
        $info = $sent
            ? 'mail envoye'
            : 'mail non envoye, verifier votre configuration';
    }
}
