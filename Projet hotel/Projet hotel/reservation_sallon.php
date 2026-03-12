<?php
include_once('config.php');
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateurID'])) {
    header("Location: loging.php"); // Rediriger vers la page de connexion
    exit;
}

// Requête pour récupérer les salons de massage disponibles
$sqlSalons = "SELECT nomSalon FROM SalonMassage WHERE statut = 'disponible'";
$resultSalons = $conn->query($sqlSalons);

// Si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dateDebut = $_POST['dateDebut'];
    $dateFin = $_POST['dateFin'];
    $utilisateurID = $_SESSION['utilisateurID'];
    $typeSalon = $_POST['type'];

    // Vérification si une réservation existe déjà pour ces dates et le même type de salon
    $sqlCheck = "SELECT COUNT(*) AS count 
                 FROM Reservation 
                 WHERE type = ? 
                 AND ((dateDebut BETWEEN ? AND ?) 
                 OR (dateFin BETWEEN ? AND ?)
                 OR (? BETWEEN dateDebut AND dateFin) 
                 OR (? BETWEEN dateDebut AND dateFin))";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("sssssss", $typeSalon, $dateDebut, $dateFin, $dateDebut, $dateFin, $dateDebut, $dateFin);

    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    $row = $resultCheck->fetch_assoc();

    if ($row['count'] > 0) {
        echo "<p style='color:  #d4af37;'>Désolé, ces dates ne sont pas disponibles pour le type de salon choisi.</p>";
    } else {
        // Limite à 30 réservations
        $sqlCountReservations = "SELECT COUNT(*) AS totalReservations FROM Reservation WHERE utilisateurID = ?";
        $stmtCount = $conn->prepare($sqlCountReservations);
        $stmtCount->bind_param("i", $utilisateurID);
        $stmtCount->execute();
        $resultCount = $stmtCount->get_result();
        $rowCount = $resultCount->fetch_assoc();

        if ($rowCount['totalReservations'] >= 30) {
            echo "<p style='color: #d4af37;'>Vous avez atteint la limite de 30 réservations simultanées.</p>";
        } else {
            // Insérer la nouvelle réservation
            $sqlInsert = "INSERT INTO Reservation (dateDebut, dateFin, type, etat, utilisateurID) VALUES (?, ?, ?, 'Confirmée', ?)";
            $stmtInsert = $conn->prepare($sqlInsert);
            $stmtInsert->bind_param("sssi", $dateDebut, $dateFin, $typeSalon, $utilisateurID);

            if ($stmtInsert->execute()) {
                echo "<p style='color:  #d4af37;'>Réservation confirmée avec succès !</p>";
            } else {
                echo "<p style='color: #d4af37;'>Erreur lors de la réservation : " . htmlspecialchars($stmtInsert->error) . "</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./CSS/reservations.css"> <!-- Lien vers le fichier CSS -->
    <title>Réserver un Salon de Massage</title>
</head>
<body>
<header>
    <h1>Bienvenue dans notre espace bien-être</h1>
    <p>Réservez un moment de détente</p>
</header>

<!-- Formulaire de réservation -->
<form method="POST" action="">
    <label for="dateDebut">Date de début :</label>
    <input type="date" name="dateDebut" required>

    <label for="dateFin">Date de fin :</label>
    <input type="date" name="dateFin" required>

    <label for="type">Choisir un salon :</label>
    <select name="type" required>
        <option value="">Choisir un salon</option>
        <?php
        // Afficher les salons disponibles
        if ($resultSalons->num_rows > 0) {
            while ($row = $resultSalons->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($row['nomSalon']) . "'>" . htmlspecialchars($row['nomSalon']) . "</option>";
            }
        } else {
            echo "<option value=''>Aucun salon disponible</option>";
        }
        ?>
    </select>

    <input type="submit" value="Réserver">
</form>
</body>
</html>
