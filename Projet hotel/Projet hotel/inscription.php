<?php
include 'config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $pseudo = $_POST['pseudo'];
    $email = $_POST['email'];
    $motDePasse = $_POST['motDePasse'];
    $adressePostale = $_POST['adressePostale'];
    $numeroTelephone = $_POST['numeroTelephone'];
    $role = "utilisateur";

    // Vérification si l'email est déjà utilisé
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // L'email existe déjà
        $message = "L'email est déjà utilisé. Veuillez en choisir un autre.";
    } else {
        // Validation du mot de passe (par exemple, minimum 8 caractères)
        if (strlen($motDePasse) < 8) {
            $message = "Le mot de passe doit contenir au moins 8 caractères.";
        } else {
          // Hashage du mot de passe avec l'algorithme BCRYPT pour sécuriser les données avant de les stocker
$motDePasse = password_hash($motDePasse, PASSWORD_BCRYPT);


            // Insertion dans la base de données
            $stmt = $conn->prepare("INSERT INTO utilisateur (pseudo, email, motDePasse, adressePostale, numeroTelephone, role) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $pseudo, $email, $motDePasse, $adressePostale, $numeroTelephone, $role);

            if ($stmt->execute()) {
                // Rediriger vers la page d'accueil
                header("Location: acceuil.html");
                exit();
            } else {
                $message = "Erreur : " . $stmt->error;
            }

            $stmt->close();
        }
    }

    // Fermer la connexion
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Utilisateur</title>
    <link rel="stylesheet" href="./CSS/reservations.css">
</head>
<body>
    <header>
        <h1>Inscription</h1>
    </header>
    <main>
        <div class="signup-form">
            <h2>Inscription</h2>
            <form method="POST" action="">
                <label for="pseudo">Pseudo :</label>
                <input type="text" id="pseudo" name="pseudo" required><br>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required><br>

                <label for="motDePasse">Mot de passe :</label>
                <input type="password" id="motDePasse" name="motDePasse" required><br>

                <label for="adressePostale">Adresse postale :</label>
                <input type="text" id="adressePostale" name="adressePostale" required><br>

                <label for="numeroTelephone">Numéro de téléphone :</label>
                <input type="text" id="numeroTelephone" name="numeroTelephone" required><br>

                <input type="submit" value="S'inscrire">
                <a href="acceuil.html">
                Retour à l'Accueil
            </a>
            </form>
            <div id="message"><?php echo $message; ?></div>
          
            
        </div>
    </main>

</body>
</html>
