<?php
// Inclusion du fichier de configuration qui contient les paramètres de la base de données
include('config.php');
// Démarrage de la session pour vérifier si l'utilisateur est connecté
session_start();

// Vérification si l'utilisateur est connecté, sinon redirection vers la page de login
if (!isset($_SESSION['utilisateurID'])) {
    header("Location: loging.php"); // Redirection vers la page de connexion
    exit(); // Arrêt du script si l'utilisateur n'est pas connecté
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avis des Clients</title>
    <style>
        /* Styles généraux pour la page */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #d4af37;
            background-color: #f9f9f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            opacity: 0;
            animation: fadeInBody 1s ease-out forwards;
        }

        /* Animation de l'apparition du corps */
        @keyframes fadeInBody {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Styles pour l'en-tête */
        header {
            color: #d4af37;
            text-align: center;
            padding: 20px 10px;
            margin-bottom: 30px;
            border-bottom: 3px solid #d4af37;
            font-family: fangsong;
            animation: slideInHeader 1s ease-out forwards;
        }

        /* Animation de l'en-tête */
        @keyframes slideInHeader {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Styles pour le titre dans l'en-tête */
        header h1 {
            font-size: 2.5rem;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Styles pour le main, contenant les avis */
        main {
            width: 80%;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            opacity: 0;
            animation: fadeInMain 1s ease-out 0.5s forwards;
        }

        /* Animation pour l'apparition du contenu principal */
        @keyframes fadeInMain {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Styles pour chaque avis */
        .avis {
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            opacity: 0;
            animation: fadeInAvis 1s ease-out forwards;
        }

        /* Animation pour l'apparition de chaque avis */
        @keyframes fadeInAvis {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Styles des éléments dans chaque avis */
        .avis h3 {
            font-size: 1.6rem;
            color: #1a73e8;
            margin: 0;
            padding-bottom: 10px;
            font-weight: bold;
        }

        .avis p {
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 10px;
            color: #555;
        }

        /* Mise en forme du retour à l'accueil */
        .btn-retour {
            background-color: #d4af37;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1.1rem;
            cursor: pointer;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            margin-top: 30px;
            transition: background-color 0.3s ease;
        }

        .btn-retour:hover {
            background-color: #b38b2c;
        }

        /* Adaptation des styles pour les petits écrans */
        @media (max-width: 768px) {
            header h1 {
                font-size: 2rem;
            }
            .avis h3 {
                font-size: 1.4rem;
            }
            main {
                width: 90%;
            }
        }
    </style>
</head>
<body>
<header>
    <h1>Avis des clients</h1>
</header>
<main>
    <h2>Avis récents</h2>
    <?php
    // Requête pour récupérer tous les avis depuis la base de données
    $sql = "SELECT * FROM avis ORDER BY date DESC";
    $result = $conn->query($sql);

    // Vérification si des avis sont présents
    if ($result->num_rows > 0) {
        // Boucle pour afficher chaque avis
        while ($row = $result->fetch_assoc()) {
            echo "<div class='avis'>"; // Début d'un avis
            echo "<label>Email :</label><p class='data'>" . htmlspecialchars($row['email']) . "</p>"; // Affichage de l'email
            echo "<label>Commentaire :</label><p class='data'>" . nl2br(htmlspecialchars($row['commentaire'])) . "</p>"; // Affichage du commentaire
            echo "<label>Date :</label><p class='date'>" . htmlspecialchars($row['date']) . "</p>"; // Affichage de la date
            echo "</div><hr>"; // Fin de l'avis et ligne de séparation
        }
    } else {
        echo "<p>Aucun avis disponible.</p>"; // Message si aucun avis n'est trouvé
    }
    // Fermeture de la connexion à la base de données
    $conn->close();
    ?>
    <!-- Lien retour à l'accueil -->
    <a href="acceuil.html" class="btn-retour">Retour à l'accueil</a>
</main>
</body>
</html>
