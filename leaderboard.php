<?php
require_once 'Database.php';

$pdo = connectDB();
$stmt = $pdo->query("
    SELECT p.username, MIN(s.moves) as best_moves 
    FROM scores s 
    JOIN players p ON s.player_id = p.id 
    GROUP BY p.id 
    ORDER BY best_moves ASC 
    LIMIT 10
");
$top10 = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classement - Memory Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> <div class="container">
        <h1>Classement Top 10</h1>
        <h2>Les meilleurs scores (9 paires)</h2>

        <?php if (count($top10) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Rang</th>
                        <th>Joueur</th>
                        <th>Meilleur (Coups)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top10 as $index => $player): ?>
                        <tr>
                            <td><strong><?= $index + 1 ?></strong></td>
                            <td><?= htmlspecialchars($player['username']) ?></td>
                            <td><strong><?= $player['best_moves'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucun score enregistré pour le moment.<br>Sois le premier à terminer une partie !</p>
        <?php endif; ?>

        <div class="header-actions">
            <a href="index.php" class="btn btn-red">Retour à l'accueil</a>
            <a href="game.php" class="btn">Jouer maintenant</a>
        </div>
    </div>
</body>
</html>