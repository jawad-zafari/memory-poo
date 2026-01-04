<?php
session_start();
require_once 'Database.php';

if (!isset($_SESSION['player_id'])) {
    header('Location: index.php');
    exit;
}

$player_id = $_SESSION['player_id'];

$pdo = connectDB();

$stmt = $pdo->prepare(' SELECT COUNT(*) as games_played, MIN(score) as best_score, AVG(moves) as avg_moves FROM scores WHERE player_id = ?
');
$stmt->execute([$player_id]);
$stats = $stmt->fetch();

$stmt = $pdo->prepare("SELECT pairs_count, moves, played_at 
    FROM scores 
    WHERE player_id = ? 
    ORDER BY played_at DESC LIMIT 5
");
$stmt->execute([$player_id]);
$recent = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> <div class="container">
        <h1>Profil de <span class="text-highlight"><?= htmlspecialchars($_SESSION['username']) ?></span></h1>

        <div class="stats" style="display: flex; justify-content: center; gap: 20px; margin-bottom: 30px;">
            <div class="score-box">
                <strong><?= $stats['games_played'] ?></strong><br>Parties jouées
            </div>
            <div class="score-box">
                <strong><?= isset($stats['best_score']) ? round($stats['best_score'], 2) : '-' ?></strong><br>Meilleur Score
            </div>            
            <div class="score-box">
                <strong><?= round($stats['avg_moves'] ?? 0) ?></strong><br>Moyenne Coups
            </div>
        </div>

        <h3>5 dernières parties :</h3>
        <?php if (count($recent) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Paires</th>
                        <th>Coups</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $game): ?>
                    <tr>
                        <td><?= $game['pairs_count'] ?></td>
                        <td><?= $game['moves'] ?></td>
                        <td><?= date('d/m H:i', strtotime($game['played_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune partie jouée récemment.</p>
        <?php endif; ?>

        <div class="header-actions">
            <a href="index.php" class="btn btn-red">Retour</a>
            <a href="game.php" class="btn">Jouer</a>
        </div>
    </div>
</body>
</html>