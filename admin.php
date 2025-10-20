<?php
require 'connexion_db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['est_connecte']) || !$_SESSION['est_connecte']) {
    header('Location: connexion.php');
    exit();
}

$requete = $pdo->query('SELECT * FROM messages ORDER BY date_reception DESC');
$messages = $requete->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<h1>Administration des messages</h1>

<?php if (empty($messages)): ?>
<p>Aucun message.</p>
<?php else: ?>
<table border="0" cellpadding="8" style="border-collapse:collapse; width:100%">
<thead>
<tr>
<th>Nom</th>
<th>Email</th>
<th>Date</th>
<th>Message</th>
<th>État</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($messages as $m): ?>
<tr style="font-weight:<?= $m['lu'] ? 'normal' : '700' ?>">
<td><?= htmlspecialchars($m['nom']) ?></td>
<td><?= htmlspecialchars($m['email']) ?></td>
<td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($m['date_reception']))) ?></td>
<td><?= nl2br(htmlspecialchars($m['contenu'])) ?></td>
<td><?= $m['lu'] ? 'Lu' : 'Non lu' ?></td>
<td style="display:flex;gap:8px">
<?php if (!$m['lu']): ?>
<form action="marquer_lu.php" method="post" style="display:inline">
<input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
<button type="submit">Marquer lu</button>
</form>
<?php endif; ?>

<form action="supprimer_message.php" method="post" onsubmit="return confirm('Supprimer ce message ?');" style="display:inline">
<input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
<button type="submit" style="font-weight:bold">Supprimer</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>

<?php include 'footer.php'; ?>
