<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Jeu de Devinette</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

  <div class="container">
    <h1>Jeu de Devinette</h1>
    <p>Devine le nombre entre <strong>0 et 99</strong> :</p>

    <input type="number" id="guess" placeholder="Entre ton nombre ici">
    <button id="checkBtn" class="btn">Vérifier</button>
    <p id="message"></p>

    <div class="btn-group">
      <a href="views/level.php?num=0" class="btn primary">Jouer</a>
      <a href="views/level.php?num=0" class="btn">Rejouer</a>
      <a href="views/levels.php" class="btn secondary">Voir les niveaux</a>
    </div>
  </div>

  <script>
    const secretNumber = Math.floor(Math.random() * 100); // 0 à 99
    let essais = 0;

    document.getElementById("checkBtn").addEventListener("click", () => {
      const valeur = Number(document.getElementById("guess").value);
      essais++;
      const msg = document.getElementById("message");

      if (valeur === secretNumber) {
        msg.textContent = `Félicitation ! le nombre exact est ${valeur} . Trouvé en ${essais} essais !`;
        msg.style.color = "limegreen";
      } else if (valeur < secretNumber) {
        msg.textContent = " Le nombre choisi est inférieur au nombre exact, essaie encore.";
        msg.style.color = "orange";
      } else {
        msg.textContent = "Le nombre choisi est supérieur au nombre exact, essaie encore.";
        msg.style.color = "red";
      }
    });
  </script>

</body>
</html>
