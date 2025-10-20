<?php
require 'connexion_db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['est_connecte']) || !$_SESSION['est_connecte']) {
    header('Location: connexion.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = (int)$_POST['id'];

    $req = $pdo->prepare('DELETE FROM messages WHERE id = ?');
    $req->execute([$id]);
}

header('Location: admin.php');
exit();
