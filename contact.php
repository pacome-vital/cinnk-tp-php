<?php
require 'connexion_db.php';
include 'header.php';


$erreur = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nom = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');
$contenu = trim($_POST['message'] ?? '');


if ($nom === '' || $email === '' || $contenu === '') {
$erreur = 'Tous les champs sont requis.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$erreur = 'Email invalide.';
} else {
$requete = $pdo->prepare("INSERT INTO messages (nom, email, contenu) VALUES (?, ?, ?)");
$requete->execute([$nom, $email, $contenu]);
$success = 'Message envoyé. Merci.';
$nom = $email = $contenu = '';
}
}
?>


<h1>Contact</h1>


<?php if ($erreur): ?>
<p style="color:red; font-weight:bold"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<?php if ($success): ?>
<p style="color:green; font-weight:bold"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>


<form method="post" style="display:flex;flex-direction:column;gap:8px;max-width:600px">
<input type="text" name="nom" placeholder="Votre nom" required value="<?= htmlspecialchars($nom ?? '') ?>">
<input type="email" name="email" placeholder="Votre email" required value="<?= htmlspecialchars($email ?? '') ?>">
<textarea name="message" rows="6" placeholder="Votre message" required><?= htmlspecialchars($contenu ?? '') ?></textarea>
<button type="submit">Envoyer</button>
</form>


<?php include 'footer.php'; ?>