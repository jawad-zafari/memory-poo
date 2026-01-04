<?php
require_once 'Database.php';
require_once 'Card.php';
session_start();

if (!isset($_SESSION['player_id'])) {
    header("Location: index.php");
    exit;
}

$pairs = 9; 


if (isset($_GET['newgame']) || !isset($_SESSION['cards'])) {
    $cards = [];
    for ($i = 1; $i <= $pairs; $i++) {
        $cards[] = new Card($i);
        $cards[] = new Card($i);
    }
    shuffle($cards);

    $_SESSION['cards'] = $cards;
    $_SESSION['moves'] = 0;
    $_SESSION['first_card_index'] = null;
    $_SESSION['mismatch_indices'] = [];   
    
    unset($_SESSION['score_saved'], $_SESSION['hide_victory']);
    
    header("Location: game.php");
    exit;
}

$cards = $_SESSION['cards'];
$moves = $_SESSION['moves'];
$mismatchIndices = $_SESSION['mismatch_indices'];
$isFinished = true; 

foreach ($cards as $c) {
    if (!$c->matched) {
        $isFinished = false;
        break;
    }
}


if (isset($_GET['clearmismatch'])) {

    foreach ($_SESSION['mismatch_indices'] as $index) {
        if (isset($cards[$index])) {
            $cards[$index]->flipped = false;
        }
    }
    $_SESSION['mismatch_indices'] = [];
    $_SESSION['cards'] = $cards; 
    
    header('Location: game.php');
    exit;
}


if (isset($_GET['flip']) && empty($mismatchIndices) && !$isFinished) {
    $index = (int)$_GET['flip'];

    if (isset($cards[$index]) && !$cards[$index]->flipped && !$cards[$index]->matched) {
        
        $cards[$index]->flipped = true;
        $_SESSION['moves']++; 

        if ($_SESSION['first_card_index'] === null) {

            $_SESSION['first_card_index'] = $index;
        } else {

            $firstIndex = $_SESSION['first_card_index'];
            $card1 = $cards[$firstIndex];
            $card2 = $cards[$index];

            if ($card1->id === $card2->id) {
                $card1->matched = true;
                $card2->matched = true;
                $cards[$firstIndex] = $card1;
                $cards[$index] = $card2;
            } else {
                $_SESSION['mismatch_indices'] = [$firstIndex, $index];
            }
            
            $_SESSION['first_card_index'] = null;
        }

        $_SESSION['cards'] = $cards;
        header('Location: game.php');
        exit;
    }
}

if ($isFinished && !isset($_SESSION['score_saved'])) {
    try {
$pdo = connectDB();
        $score = ($pairs > 0) ? ($moves / $pairs) : 0;
        
        $stmt = $pdo->prepare("INSERT INTO scores (player_id, pairs_count, moves, score) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['player_id'], $pairs, $moves, $score]);
        
        $_SESSION['score_saved'] = true;
    } catch (Exception $e) {
    }
}

if (isset($_GET['hideoverlay'])) {
    $_SESSION['hide_victory'] = true;
    header('Location: game.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Game</title>
    <link rel="stylesheet" href="style.css">
    <?php 

if (!empty($mismatchIndices)): 
    ?>
        <meta http-equiv="refresh" content="1.2;url=game.php?clearmismatch=1">
    <?php endif; ?>
</head>
<body class="game-page">
    <div class="container">
        <div class="header">
            <h2>Coups : <?= $_SESSION['moves'] ?></h2>
            <div class="header-actions">
                <a href="?newgame=1" class="btn">Nouvelle partie</a>
                <a href="profile.php" class="btn">Mon profil</a>
                <a href="leaderboard.php" class="btn">Classement</a>
                <a href="index.php" class="btn btn-red">Accueil</a>
            </div>
        </div>
    </div>
    
   <div class="game-container">
    <div class="grid">
        <?php foreach ($cards as $i => $c): 
            $flipped = $c->flipped;
            $matched = $c->matched;

            $isMismatch = in_array($i, $mismatchIndices);
            $disabledClass = ($isFinished || !empty($mismatchIndices)) ? 'disabled' : '';
        ?>
            <div class="card-wrapper">
                <a href="?flip=<?= $i ?>" class="card-link <?= $matched ? 'matched' : '' ?> <?= $disabledClass ?>">
                    <div class="card <?= $flipped ? 'flipped' : 'unflipped' ?> <?= $isMismatch ? 'mismatch' : '' ?>">
                        <div class="card-inner">
                            <div class="front">
                                <img src="images/<?= $c->id ?>.jpg" alt="Carte">
                            </div>
                            <div class="back">
                                <img src="images/back.jpg" alt="Dos">
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

    <?php if ($isFinished && !isset($_SESSION['hide_victory'])): ?>
        <div class="overlay" id="victoryOverlay">
            <div class="modal">
                <h1>🎉 Bravo ! 🎉</h1>
                <p><?= htmlspecialchars($_SESSION['username']) ?></p>
                <div class="score-box">
                    <strong>Coups : <?= $_SESSION['moves'] ?></strong><br>
                    <?php 
                        $finalScore = ($pairs > 0) ? ($_SESSION['moves'] / $pairs) : 0;
                    ?>
                    <small>Score : <?= round($finalScore, 2) ?></small>
                </div>
                <div class="modal-actions">
                    <a href="?hideoverlay=1" class="btn btn-transparent">Fermer</a>
                    <a href="?newgame=1" class="btn">Rejouer</a>
                    <a href="index.php" class="btn btn-gradient-red">Accueil</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>