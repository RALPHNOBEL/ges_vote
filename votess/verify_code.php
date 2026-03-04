<?php
session_start();
header('Content-Type: application/json');
include '_config/db.php';
include '_classes/Etudiante.php';

if(!isset($_SESSION['id_e'])){
 echo json_encode(['success'=>false,'message'=>'Session expirée']); exit;
}
$code = $_POST['code'] ?? '';
$et = new Etudiante($db);
if($et->verifyCode($_SESSION['id_e'],$code)){
 $_SESSION['verified']=true;
 echo json_encode(['success'=>true,'redirect'=>'vote.php']);
}else{
 echo json_encode(['success'=>false,'message'=>'Code incorrect']);
}
