<?php
require 'connexion_db.php';
/** @var PDO $pdo */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Erreur : ID d'article non valide.");
}

$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['titre']) && !empty($_POST['contenu'])) {
        $requete = $pdo->prepare("UPDATE articles SET titre = ?, contenu = ? WHERE id = ?");
        $requete->execute([$_POST['titre'], $_POST['contenu'], $id]);

        header("Location: article.php?id=" . $id);
        exit();
    }
}

$requete = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$requete->execute([$id]);
$article = $requete->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Article introuvable.");
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Modifier un article</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<a href="blog.php">Retour au blog</a>
<hr>

<h1>Modifier l’article</h1>

<form style="display: flex; flex-direction: column; gap: 10px" method="post">
    <input type="text" name="titre" value="<?= htmlspecialchars($article['titre']) ?>" required>
    <textarea name="contenu" rows="10" required><?= htmlspecialchars($article['contenu']) ?></textarea>
    <button type="submit">Enregistrer les modifications</button>
</form>

</body>
</html>
