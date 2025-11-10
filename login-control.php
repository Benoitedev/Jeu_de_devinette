<?php
session_start();

 
include_once("includes/config.php"); // Ajuste le chemin si nécessaire

$errors = [];
$email = trim($_POST['email'] ?? '');
$motdepasse = $_POST['motdepasse'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // --- Validation email ---
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email invalide";
    }

    // --- Validation mot de passe ---
    if ($motdepasse === '') {
        $errors['motdepasse'] = "Le mot de passe est obligatoire";
    }

    // --- Si pas d'erreurs, vérifier en base ---
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, nom, prenom, email, motdepasse FROM users WHERE email = ?");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Vérification du mot de passe
                if (password_verify($motdepasse, $user['motdepasse'])) {
                    // Connexion réussie → Stocker les infos en session
                    $_SESSION['user_id']     = $user['id'];
                    $_SESSION['user_nom']    = $user['nom'];
                    $_SESSION['user_prenom'] = $user['prenom'];
                    $_SESSION['user_email']  = $user['email'];

                    header("Location: views/accueil.php"); // Redirection vers la page d'accueil
                    exit();
                } else {
                    $errors['motdepasse'] = "Mot de passe incorrect.";
                }
            } else {
                $errors['email'] = "Email introuvable.";
            }

            $stmt->close();
        } else {
            $errors['general'] = "Erreur SQL : " . $conn->error;
        }
    }
}

// --- Retour au formulaire avec erreurs ---
if (!empty($errors)) {
    $_SESSION['login_errors'] = $errors;
    $_SESSION['old_email'] = $email;
    header("Location: login.php");
    exit();
}

// --- Fermer la connexion ---
$conn->close();
?>
