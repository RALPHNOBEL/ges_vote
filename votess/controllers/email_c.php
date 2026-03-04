<?php
$data = json_decode(file_get_contents('php://input'), true);
if (isset($data['email'])) {

include_once '../_classes/Etudiante.php';
$db = include '../_config/db.php';
require_once __DIR__ . '/../lib/Send_mail.php';

session_start();
$send_mail = new Send_mail();
$etudiantModel = new Etudiante($db);

// Récupération des données JSON envoyées


if (!isset($data['email']) || empty($data['email'])) {
    echo json_encode(['success' => false, 'message' => 'Email requis']);
    exit;
}

$email = $data['email'];

// Récupérer l'utilisateur par email
$user = $etudiantModel->etudian($email); 
if ($user) {
    $userId = $user['id_e'] ?? $user['id_e']; 
    // Générer un code
    $code = random_int(100000, 999999);

    $_SESSION['code'] = $code;
    $_SESSION['email'] = $email;

    $envoyer = $etudiantModel->savecode($userId, $code);

    // if ($envoyer) {
        // Envoi du mail
        $sent = $send_mail->Sendmail($email, "Code de vote", "<h2>Votre code est : $code</h2>");

        if(!$sent){
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors de l’envoi du mail'
            ]);
            exit;
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Code envoyé avec succès'
        ]);
        
    //     exit;
    // } else {
       
        exit;
    // }
} else {
    echo json_encode(['success' => false, 'message' => 'Vous n\'êtes pas étudiante. Désolé']);
    exit;
}
}
