<?php
include_once('config.php');
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateurID'])) {
    header("Location: loging.php"); // Redirige vers la page de connexion si non connecté
    exit;
}

// Récupérer les chambres disponibles depuis la base de données
$sqlChambres = "SELECT nomChambre FROM Chambre WHERE statut = 'disponible'";
$resultChambres = $conn->query($sqlChambres);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation de Chambre</title>
    <link rel="stylesheet" href="./CSS/reservations.css"> <!-- Lien vers le fichier CSS -->
</head>
<body>
<header>
    <h1>Bienvenue dans notre Hôtel de Luxe</h1>
    <p>Réservez une chambre pour une expérience unique et inoubliable</p>
</header>

<form method="POST" action=""> <!-- Formulaire de réservation -->
    <label for="dateDebut">Date de début :</label>
    <input type="date" name="dateDebut" required>

    <label for="dateFin">Date de fin :</label>
    <input type="date" name="dateFin" required>

    <label for="type">Type de réservation :</label>
    <select name="type" required>
        <option value="">Choisir une chambre</option>
        <?php
        if ($resultChambres->num_rows > 0) {
            while ($row = $resultChambres->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($row['nomChambre']) . "'>" . htmlspecialchars($row['nomChambre']) . "</option>";
            }
        } else {
            echo "<option value=''>Aucune chambre disponible</option>";
        }
        ?>
    </select>

    <input type="submit" value="Réserver">
</form>

<?php
// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dateDebut = $_POST['dateDebut'];
    $dateFin = $_POST['dateFin'];
    $utilisateurID = $_SESSION['utilisateurID'];
    $typeChambre = $_POST['type']; // Nom de la chambre sélectionnée

    // Vérification du type de chambre
    if (empty($typeChambre)) {
        echo "<p style='color:  #d4af37;'>Veuillez sélectionner un type de chambre.</p>";
    } else {
        // Vérifier que la date de début est avant la date de fin
        if ($dateDebut >= $dateFin) {
            echo "<p style='color:  #d4af37;'>La date de début doit être antérieure à la date de fin.</p>";
        } else {
            // Vérifier les conflits de dates
            $sqlCheck = "SELECT COUNT(*) AS count FROM Reservation WHERE type = ? AND ((datedebut BETWEEN ? AND ?) OR (dateFin BETWEEN ? AND ?))";
            $stmtCheck = $conn->prepare($sqlCheck);
            $stmtCheck->bind_param("sssss", $typeChambre, $dateDebut, $dateFin, $dateDebut, $dateFin);
            $stmtCheck->execute();
            $resultCheck = $stmtCheck->get_result();
            $row = $resultCheck->fetch_assoc();

            if ($row['count'] > 0) {
                echo "<p style='color:  #d4af37;'>Désolé, la chambre sélectionnée est déjà réservée pour ces dates.</p>";
            } else {
                // Vérifier le nombre total de réservations
                $sqlCountReservations = "SELECT COUNT(*) AS totalReservations FROM Reservation";
                $resultCount = $conn->query($sqlCountReservations);
                $rowCount = $resultCount->fetch_assoc();

                if ($rowCount['totalReservations'] >= 30) {
                    echo "<p style='color:  #d4af37;'>Le nombre maximum de réservations est atteint.</p>";
                } else {
                    // Insérer une nouvelle réservation si tout est valide
                    $sqlRes = "INSERT INTO Reservation (datedebut, dateFin, type, etat, utilisateurID) VALUES (?, ?, ?, 'Confirmée', ?)";
                    $stmtRes = $conn->prepare($sqlRes);
                    $stmtRes->bind_param("sssi", $dateDebut, $dateFin, $typeChambre, $utilisateurID);

                    if ($stmtRes->execute()) {
                        echo "<p style='color:  #d4af37;'>Réservation confirmée avec succès.</p>";
                    } else {
                        echo "<p style='color:  #d4af37;'>Erreur lors de la réservation : " . $stmtRes->error . "</p>";
                    }
                }
            }
        }
    }
}
?>
</body>
</html>

