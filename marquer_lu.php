<?php
require 'connexion_db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['est_connecte']) || !$_SESSION['est_connecte']) {
    header('Location: connexion.php');
    exit();
}

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $requete = $pdo->prepare('UPDATE messages SET lu = 1 WHERE id = ?');
    $requete->execute([$id]);
}

header('Location: admin.php');
exit();
