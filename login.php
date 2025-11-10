<?php
session_start();
$errors = $_SESSION['login_errors'] ?? [];
$old_email = $_SESSION['old_email'] ?? '';
unset($_SESSION['login_errors'], $_SESSION['old_email']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - JEU DE DEVINETTE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="./Others/login.css">
</head>

<body>
    
    <div class="login-container">
        <div class="login-left">
            <h2>JEU DE DEVINETTE</h2>
            <p>Accédez à votre espace personnel pour gérer tous vos services en un seul endroit.</p>
         
        <div class="login-right">
            <div class="login-form-container">
                 
                <h2>Connexion à votre compte</h2>
                <p>Entrez vos identifiants pour accéder à votre espace</p>

                <form id="loginForm" method="POST" action="login-control.php">
                    
                    <!-- Champ Email -->
                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($old_email) ?>"
                                placeholder="exemple@email.com">
                        </div>
                        <?php if(isset($errors['email'])): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> <?= $errors['email'] ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Champ Mot de passe -->
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="motdepasse" class="form-control"
                                placeholder="Votre mot de passe">
                            <i class="fas fa-eye password-toggle" id="passwordToggle"></i>
                        </div>
                        <?php if(isset($errors['motdepasse'])): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> <?= $errors['motdepasse'] ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Message erreur case à cocher -->
                    <?php if(isset($errors['remember'])): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> <?= $errors['remember'] ?>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn-login">Se connecter</button>

                    <div class="separator">Ou continuer avec</div>


                        Vous n'avez pas de compte? <a href="register.php">Créer un compte</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
