<?php
include_once('config.php'); // Inclusion de la configuration pour la connexion à la base de données
session_start(); // Démarre une session PHP pour vérifier l'utilisateur connecté

// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['utilisateurID'])) {
    header("Location: loging.php"); // Si l'utilisateur n'est pas connecté, rediriger vers la page de connexion
    exit;
}

// Requête pour récupérer les restaurants disponibles dans la base de données
$sqlRestaurants = "SELECT nomResteau FROM Restaurant WHERE statuts = 'disponible'";
$resultRestaurants = $conn->query($sqlRestaurants); // Exécuter la requête SQL pour obtenir les restaurants disponibles

// Si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dateDebut = $_POST['dateDebut']; // Récupérer la date de début de la réservation
    $dateFin = $_POST['dateFin']; // Récupérer la date de fin de la réservation
    $utilisateurID = $_SESSION['utilisateurID']; // Récupérer l'ID de l'utilisateur connecté
    $typeRestaurant = $_POST['type']; // Récupérer le restaurant sélectionné

    // Vérification si une réservation existe déjà pour ces dates et ce type de restaurant
    $sqlCheck = "SELECT COUNT(*) AS count 
                 FROM Reservation 
                 WHERE ((datedebut BETWEEN ? AND ?) OR (dateFin BETWEEN ? AND ?)) 
                 AND type = ?";
    $stmtCheck = $conn->prepare($sqlCheck); // Préparer la requête pour vérifier les dates
    $stmtCheck->bind_param("sssss", $dateDebut, $dateFin, $dateDebut, $dateFin, $typeRestaurant); // Lier les paramètres à la requête

    $stmtCheck->execute(); // Exécuter la requête
    $resultCheck = $stmtCheck->get_result(); // Récupérer le résultat de la requête
    $row = $resultCheck->fetch_assoc(); // Récupérer les résultats sous forme associative

    if ($row['count'] > 0) {
        echo "<p>Désolé, ces dates ne sont pas disponibles pour ce restaurant.</p>";
    } else {
        // Nouvelle vérification : Limite à 30 réservations
        $sqlCountReservations = "SELECT COUNT(*) AS totalReservations FROM Reservation";
        $resultCount = $conn->query($sqlCountReservations); // Exécuter la requête pour compter le nombre total de réservations
        $rowCount = $resultCount->fetch_assoc();

        if ($rowCount['totalReservations'] >= 30) {
            echo "<p>Désolé, le nombre maximal de réservations (30) a été atteint.</p>";
        } else {
            // Si le nombre total de réservations est inférieur à 30, insérer la nouvelle réservation
            $sqlRes = "INSERT INTO Reservation (datedebut, dateFin, type, etat, utilisateurID) 
                       VALUES (?, ?, ?, 'Confirmée', ?)";
            $stmtRes = $conn->prepare($sqlRes); // Préparer la requête pour insérer la réservation
            $stmtRes->bind_param("sssi", $dateDebut, $dateFin, $typeRestaurant, $utilisateurID); // Lier les paramètres à la requête

            if ($stmtRes->execute()) {
                echo "<p>Réservation confirmée avec succès !</p>";
            } else {
                echo "<p>Erreur lors de la réservation : " . htmlspecialchars($stmtRes->error) . "</p>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./CSS/reservations.css"> <!-- Lien vers le fichier CSS -->
    <title>Réserver une table</title>
</head>
<body>
<header>
    <h1>Bienvenue dans notre Restaurant Gourmet</h1>
    <p>Réservez une table</p>
</header>

<!-- Formulaire de réservation -->
<form method="POST" action="">
    <label for="dateDebut">Date début :</label>
    <input type="date" name="dateDebut" required>

    <label for="dateFin">Date fin :</label>
    <input type="date" name="dateFin" required>

    <label for="type">Type (Restaurant) :</label>
    <select name="type" required>
        <option value="">Choisir une table</option>
        <?php
        // Vérifier si des restaurants sont disponibles
        if ($resultRestaurants->num_rows > 0) {
            while ($row = $resultRestaurants->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($row['nomResteau']) . "'>" . htmlspecialchars($row['nomResteau']) . "</option>";
            }
        } else {
            echo "<option value=''>Aucun restaurant disponible</option>";
        }
        ?>
    </select>

    <input type="submit" value="Réserver">
</form>
</body>
</html>
