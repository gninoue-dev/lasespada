<?php
// ══════════════════════════════════════════════════════
//  public/historiques.php — Historique des sinistres
//  Accessible uniquement aux utilisateurs connectés
// ══════════════════════════════════════════════════════

require_once "../includes/session.php";
require_once "../includes/functions.php";
require_once "../config/database.php";
requireUser();

$user_id = $_SESSION["user_id"];

// 🔹 Récupérer les sinistres de l'utilisateur
$stmt = $pdo->prepare("SELECT date_sinistre, type_sinistre, score_sinistre, decision 
                       FROM sinistres 
                       WHERE utilisateur_id = :id 
                       ORDER BY date_sinistre DESC");
$stmt->execute(["id" => $user_id]);
$sinistres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes sinistres</title>
    <link rel="stylesheet" href="../assets/css/historique.css">
  <link rel="stylesheet" href="../assets/css/animations.css">
</head>
<body class="large-screen">
  <div class="wrap">
    <p style="margin:16px 0"><a href="dashbord.php">← Retour au tableau de bord</a></p>
    <div class="table-wrapper">
      <table class="table-responsive card-list-table">
        <thead>
          <tr>
            <th>DATES</th>
            <th>TYPES</th>
            <th>SCORES</th>
            <th>Niveau de risque</th>
            <th>Décision</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($sinistres as $s): ?>
            <tr>
              <td data-title="DATES"><?= htmlspecialchars($s["date_sinistre"]) ?></td>
              <td data-title="TYPES"><?= htmlspecialchars($s["type_sinistre"]) ?></td>
              <td data-title="SCORES"><?= $s["score_sinistre"] ?></td>
              <td data-title="niveaux de risques">
                <?php
                  if ($s["score_sinistre"] >= 70) echo "Élevé";
                  elseif ($s["score_sinistre"] >= 40) echo "Moyen";
                  else echo "Faible";
                ?>
              </td>
              <td data-title="Décision"><?= badgeStatut($s["decision"]) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$sinistres): ?><tr><td colspan="5">Aucun sinistre déclaré.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>