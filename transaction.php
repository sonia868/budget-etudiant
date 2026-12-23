<?php
require 'config/db.php';

// 1. Les catégories pour la liste déroulante
$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
$idsValides = array_column($categories, 'id');

// 2. Valeurs par défaut (pour réafficher le formulaire en cas d'erreur)
$erreurs = [];
$montant = '';
$description = '';
$date = date('Y-m-d');
$categorie_id = '';
$type = 'depense';

// 3. Traitement quand le formulaire est envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant      = trim($_POST['montant'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $date         = $_POST['date_transaction'] ?? '';
    $categorie_id = $_POST['categorie_id'] ?? '';
    $type         = $_POST['type'] ?? '';

    // virgule décimale -> point
    $montant = str_replace(',', '.', $montant);

    // Validation
    if (!is_numeric($montant) || (float)$montant <= 0) {
        $erreurs[] = 'Le montant doit être un nombre positif.';
    }
    if ($description === '' || mb_strlen($description) > 100) {
        $erreurs[] = 'La description est obligatoire (100 caractères maximum).';
    }
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) {
        $erreurs[] = 'La date est invalide.';
    }
    if (!in_array($categorie_id, $idsValides)) {
        $erreurs[] = 'Choisissez une catégorie valide.';
    }
    if (!in_array($type, ['revenu', 'depense'], true)) {
        $erreurs[] = 'Choisissez un type valide.';
    }

    // Insertion seulement s'il n'y a aucune erreur
    if (empty($erreurs)) {
        $sql = 'INSERT INTO transactions
                    (montant, description, date_transaction, categorie_id, type, utilisateur_id)
                VALUES
                    (:montant, :description, :date, :categorie_id, :type, :utilisateur_id)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':montant'        => $montant,
            ':description'    => $description,
            ':date'           => $date,
            ':categorie_id'   => $categorie_id,
            ':type'           => $type,
            ':utilisateur_id' => 1,   // provisoire, avant l'authentification
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une transaction</title>
</head>
<body>
    <h1>Ajouter une transaction</h1>

    <?php if (!empty($erreurs)): ?>
        <ul style="color:red">
            <?php foreach ($erreurs as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="ajouter.php">
        <p>
            <label>Type :
                <select name="type">
                    <option value="depense" <?= $type === 'depense' ? 'selected' : '' ?>>Dépense</option>
                    <option value="revenu"  <?= $type === 'revenu'  ? 'selected' : '' ?>>Revenu</option>
                </select>
            </label>
        </p>
        <p>
            <label>Montant (€) :
                <input type="text" name="montant" value="<?= htmlspecialchars($montant) ?>" required>
            </label>
        </p>
        <p>
            <label>Description :
                <input type="text" name="description" maxlength="100"
                       value="<?= htmlspecialchars($description) ?>" required>
            </label>
        </p>
        <p>
            <label>Date :
                <input type="date" name="date_transaction" value="<?= htmlspecialchars($date) ?>" required>
            </label>
        </p>
        <p>
            <label>Catégorie :
                <select name="categorie_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= (string)$categorie_id === (string)$c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <button type="submit">Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>