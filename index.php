<?php
ob_start(); 
require_once 'Card.php'; 
session_start();
require_once 'Database.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $username = trim($_POST['username']);
    
    if (!empty($username)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM players WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $_SESSION['player_id'] = $user['id'];
            } else {
                $stmtInsert = $pdo->prepare("INSERT INTO players (username) VALUES (?)");
                $stmtInsert->execute([$username]);
                $_SESSION['player_id'] = $pdo->lastInsertId();
            }

            $_SESSION['username'] = $username;
            
            unset($_SESSION['cards_objects']);
            unset($_SESSION['moves']);
            unset($_SESSION['game_over']);
            
            header("Location: index.php");
            exit;
            
        } catch (Exception $e) {
            $error = "Erreur système";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Memory Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Memory Game</h1>

        <?php if (!isset($_SESSION['player_id'])): ?>
            <div class="login-section">
<p>Entrez votre nom :</p>                
<?php if($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
                
                <form method="post">
                    <input type="text" name="username" placeholder="nom d'utilisateur" required maxlength="20">
                    <br><br>
                    <button type="submit" class="btn btn-lg"> Connectez-vous au jeu</button>
                </form>
            </div>

        <?php else: ?>
            <div class="welcome-section">
                <p>سلام <strong class="text-highlight"><?= htmlspecialchars($_SESSION['username']) ?></strong>Bienvenue !</p>
                
                <div class="action-section">
                    <a href="game.php?newgame=1" class="btn btn-xl"> Commencer une nouvelle partie</a>
                </div>

                <div class="menu-section">
                    <a href="leaderboard.php" class="btn"> Liste des meilleurs</a>
                    <a href="profile.php" class="btn"> Mon profil</a>
                    <a href="?logout=1" class="btn btn-red">Quitter</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>