<?php
session_start();
header('Content-Type: application/json');
include '_config/db.php';
include '_classes/Etudiante.php';
require_once __DIR__ . '/lib/Send_mail.php';

$data = json_decode(file_get_contents("php://input"), true);
if(empty($data['email'])){
 echo json_encode(['success'=>false,'message'=>'Email requis']); exit;
}
$email = trim($data['email']);
$et = new Etudiante($db);
$user = $et->etudian($email);
if(!$user){
 echo json_encode(['success'=>false,'message'=>'Email non reconnu']); exit;
}
$code = random_int(100000,999999);
$_SESSION['id_e']=$user['id_e'];
$_SESSION['email']=$email;
$et->savecode($user['id_e'],$code);
$mail = new Send_mail();
$mail->sendmail($email,'Code de vote',"<h2>$code</h2>");
echo json_encode(['success'=>true]);
