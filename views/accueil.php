<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../public/css/style.css">
  <title>Jeu de Devinette</title>
</head>
<body class="home">


  <h1>Bienvenue dans le Jeu de Devinette</h1>
  <p>Le but du jeu est simple : Deviner le nombre secret. Commence par le niveau d'essai et progresse pour débloquer tous les autres niveaux.  
            Saurez-vous trouver le nombre exact et battre votre score ? 
        </p>


  <button id="commencer">Commencer</button>
  <br><br>
  <a href="levels.php" id="voirLevels">Voir les niveaux</a>

  <script>
    document.getElementById("commencer").addEventListener("click", () => {
      window.location.href = "level.php?num=0";
    });
  </script>

</body>
</html>
