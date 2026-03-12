<?php
session_start();

if (!isset($_SESSION['utilisateurID'])) {
    header("Location: loging.php");
    exit();
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = "Votre message a bien ete envoye.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous</title>
    <link rel="stylesheet" href="./CSS/reservations.css">
</head>
<body>
<header>
    <h1>Contactez-nous</h1>
</header>

<form action="" method="POST">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" required>

    <label for="prenom">Prenom *</label>
    <input type="text" id="prenom" name="prenom" required>

    <label for="entreprise">Entreprise</label>
    <input type="text" id="entreprise" name="entreprise">

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" required>

    <label for="pays">Pays *</label>
    <select id="pays" name="pays" required>
        <option value="">-- Selectionnez votre pays --</option>
        <option value="france">France</option>
        <option value="belgique">Belgique</option>
        <option value="suisse">Suisse</option>
        <option value="canada">Canada</option>
    </select>

    <label for="sujet">Sujet *</label>
    <input type="text" id="sujet" name="sujet" required>

    <label for="message">Message *</label>
    <input type="text" id="message" name="message" required>

    <input type="submit" value="Contact">
    <?php if ($message !== ''): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <a href="acceuil.html">Retour a l'Accueil</a>
</form>
</body>
</html>
