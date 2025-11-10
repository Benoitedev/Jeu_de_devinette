 <?php
include_once("./includes/config.php");

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom           = trim($_POST['nom'] ?? '');
    $prenom        = trim($_POST['prenom'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $motdepasse    = $_POST['motdepasse'] ?? '';
    $confirmation  = $_POST['confirmation'] ?? '';

    // --- Validation des champs ---
    if (empty($nom) || strlen($nom) < 3)
        $errors['nom'] = "Le nom doit contenir au moins 3 caractères.";

    if (empty($prenom) || strlen($prenom) < 3)
        $errors['prenom'] = "Le prénom doit contenir au moins 3 caractères.";

    if (empty($email))
        $errors['email'] = "L'email est obligatoire.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email'] = "Format d'email invalide.";
    else {
        // Vérification si l'email existe déjà
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0)
            $errors['email'] = "Cet email est déjà utilisé.";
        $stmt->close();
    }

    if (empty($motdepasse) || strlen($motdepasse) < 8)
        $errors['motdepasse'] = "Le mot de passe doit contenir au moins 8 caractères.";

    if (empty($confirmation) || $motdepasse !== $confirmation)
        $errors['confirmation'] = "Les mots de passe ne correspondent pas.";

    // --- Insertion en base ---
    if (empty($errors)) {
        $motdepasse_hash = password_hash($motdepasse, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (nom, prenom, email, motdepasse) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nom, $prenom, $email, $motdepasse_hash);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $errors['general'] = "Erreur lors de l'inscription : " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>
