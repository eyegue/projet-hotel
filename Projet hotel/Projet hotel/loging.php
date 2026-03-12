<?php
include 'config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email !== '' && $password !== '') {
        $sql = "SELECT * FROM utilisateur WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['motDePasse']) || $password === $user['motDePasse']) {
                session_start();
                $_SESSION['utilisateurID'] = $user['utilisateurID'];
                $_SESSION['pseudo'] = $user['pseudo'];
                $_SESSION['role'] = $user['role'];
                header("Location: acceuil.html");
                exit();
            }

            $message = "Mot de passe incorrect.";
        } else {
            $message = "Aucun utilisateur trouve avec cet email.";
        }

        $stmt->close();
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification</title>
    <link rel="stylesheet" href="./CSS/reservations.css">
</head>
<body>
    <header>
        <div class="login-form">
            <h1>Authentification</h1>
        </div>
    </header>

    <main>
        <div id="message"><?php echo htmlspecialchars($message); ?></div>

        <form method="POST" action="">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required><br>

            <input type="submit" value="Se connecter">
        </form>
    </main>
</body>
</html>
