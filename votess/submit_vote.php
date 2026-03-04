<?php
session_start();
include '_config/db.php';
include '_classes/Vote.php';

if(!isset($_SESSION['verified'],$_SESSION['id_e'])){
 die('Accès refusé');
}
$id_c = $_POST['id_c'] ?? null;
$vote = new Vote($db);
if($vote->hasVoted($_SESSION['id_e'])){
 die('Vote déjà effectué');
}
$vote->addVote($_SESSION['id_e'],$id_c);
unset($_SESSION['verified']);
echo 'Vote enregistré';
