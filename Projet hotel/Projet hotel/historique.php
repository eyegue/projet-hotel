<?php
include 'config.php';
session_start();

if (!isset($_SESSION['utilisateurID'])) {
    header("Location: loging.php");
    exit();
}

$utilisateurID = $_SESSION['utilisateurID'];
$reservations = [];

$stmt = $conn->prepare(
    "SELECT reservationID, dateDebut, dateFin, type, etat
     FROM reservation
     WHERE utilisateurID = ?
     ORDER BY dateDebut DESC, reservationID DESC"
);
$stmt->bind_param("i", $utilisateurID);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $reservations[] = $row;
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des reservations</title>
    <link rel="stylesheet" href="./CSS/reservations.css">
</head>
<body>
    <header>
        <h1>Historique des reservations</h1>
    </header>
    <main style="max-width: 900px; margin: 40px auto;">
        <?php if (count($reservations) === 0): ?>
            <p>Aucune reservation trouvee pour votre compte.</p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; background: #fff;">
                <thead>
                    <tr>
                        <th style="padding: 12px; border: 1px solid #ddd;">ID</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Debut</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Fin</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Type</th>
                        <th style="padding: 12px; border: 1px solid #ddd;">Etat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td style="padding: 12px; border: 1px solid #ddd; text-align: center;"><?php echo htmlspecialchars($reservation['reservationID']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; text-align: center;"><?php echo htmlspecialchars($reservation['dateDebut']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; text-align: center;"><?php echo htmlspecialchars($reservation['dateFin'] ?? '-'); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; text-align: center;"><?php echo htmlspecialchars($reservation['type']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; text-align: center;"><?php echo htmlspecialchars($reservation['etat']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <p style="margin-top: 24px;"><a href="acceuil.html">Retour a l'accueil</a></p>
    </main>
</body>
</html>
