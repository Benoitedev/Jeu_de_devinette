 <?php
// Importation du contrôle du formulaire
$errors = [];
require("register-control.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Jeu de Devinette</title>
   <link rel="stylesheet" href="./Others/register.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="auth-container">
        <h2>Créer un compte</h2>
        <p class="form-subtitle">Remplissez les champs ci-dessous pour vous inscrire</p>

        <?php if(!empty($errors['general'])): ?>
            <div class="error-message"><?= $errors['general'] ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom :</label>
                <div class="input-icon">
                    <span><i class="fas fa-user"></i></span>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" 
                        class="<?= !empty($errors['nom']) ? 'error' : '' ?>" placeholder="Votre nom" required>
                </div>
                <?php if(!empty($errors['nom'])): ?>
                    <span class="error-message"><?= $errors['nom'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom :</label>
                <div class="input-icon">
                    <span><i class="fas fa-user"></i></span>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" 
                        class="<?= !empty($errors['prenom']) ? 'error' : '' ?>" placeholder="Votre prénom" required>
                </div>
                <?php if(!empty($errors['prenom'])): ?>
                    <span class="error-message"><?= $errors['prenom'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email :</label>
                <div class="input-icon">
                    <span><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                        class="<?= !empty($errors['email']) ? 'error' : '' ?>" placeholder="exemple@email.com" required>
                </div>
                <?php if(!empty($errors['email'])): ?>
                    <span class="error-message"><?= $errors['email'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="motdepasse">Mot de passe :</label>
                <div class="input-icon">
                    <span><i class="fas fa-lock"></i></span>
                    <input type="password" id="motdepasse" name="motdepasse" 
                        class="<?= !empty($errors['motdepasse']) ? 'error' : '' ?>" 
                        placeholder="8 caractères minimum" required>
                </div>
                <?php if(!empty($errors['motdepasse'])): ?>
                    <span class="error-message"><?= $errors['motdepasse'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="confirmation">Confirmez le mot de passe :</label>
                <div class="input-icon">
                    <span><i class="fas fa-lock"></i></span>
                    <input type="password" id="confirmation" name="confirmation" 
                        class="<?= !empty($errors['confirmation']) ? 'error' : '' ?>" 
                        placeholder="Retapez le mot de passe" required>
                </div>
                <?php if(!empty($errors['confirmation'])): ?>
                    <span class="error-message"><?= $errors['confirmation'] ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-register">S'inscrire</button>
        </form>
    </div>

</body>
</html>
