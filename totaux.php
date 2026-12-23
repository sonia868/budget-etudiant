<?php
require 'config/db.php';

// Solde global : revenus moins dépenses
$solde = $pdo->query(
    "SELECT COALESCE(SUM(CASE WHEN c.type = 'revenu' THEN t.montant ELSE -t.montant END), 0)
     FROM transactions t
     JOIN categories c ON c.id = t.id_categorie"
)->fetchColumn();

// Totaux par mois
$parMois = $pdo->query(
    "SELECT DATE_FORMAT(t.date_operation, '%Y-%m') AS mois,
            SUM(CASE WHEN c.type = 'revenu'  THEN t.montant ELSE 0 END) AS revenus,
            SUM(CASE WHEN c.type = 'depense' THEN t.montant ELSE 0 END) AS depenses
     FROM transactions t
     JOIN categories c ON c.id = t.id_categorie
     GROUP BY mois
     ORDER BY mois DESC"
)->fetchAll();

// Mois choisi (par défaut : le mois en cours), au format AAAA-MM
$mois = $_GET['mois'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $mois)) {
    $mois = date('Y-m');
}

// Dépenses par catégorie pour ce mois
$stmt = $pdo->prepare(
    "SELECT c.nom, SUM(t.montant) AS total
     FROM transactions t
     JOIN categories c ON c.id = t.id_categorie
     WHERE c.type = 'depense'
       AND DATE_FORMAT(t.date_operation, '%Y-%m') = :mois
     GROUP BY c.id, c.nom
     ORDER BY total DESC"
);
$stmt->execute([':mois' => $mois]);
$parCategorie = $stmt->fetchAll();

function eur($n) { return number_format((float)$n, 2, ',', ' ') . ' €'; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Totaux</title>
</head>
<body>
    <h1>Totaux</h1>
    <p><a href="index.php">← Retour aux transactions</a></p>

    <h2>Solde : <?= eur($solde) ?></h2>

    <h2>Par mois</h2>
    <table border="1">
        <tr><th>Mois</th><th>Revenus</th><th>Dépenses</th><th>Solde du mois</th></tr>
        <?php foreach ($parMois as $m): ?>
            <tr>
                <td><a href="totaux.php?mois=<?= htmlspecialchars($m['mois']) ?>"><?= htmlspecialchars($m['mois']) ?></a></td>
                <td><?= eur($m['revenus']) ?></td>
                <td><?= eur($m['depenses']) ?></td>
                <td><?= eur($m['revenus'] - $m['depenses']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Dépenses par catégorie (<?= htmlspecialchars($mois) ?>)</h2>
    <?php if (empty($parCategorie)): ?>
        <p>Aucune dépense ce mois-ci.</p>
    <?php else: ?>
        <table border="1">
            <tr><th>Catégorie</th><th>Total</th></tr>
            <?php foreach ($parCategorie as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['nom']) ?></td>
                    <td><?= eur($c['total']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>