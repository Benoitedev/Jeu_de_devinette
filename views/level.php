<?php
$level = isset($_GET['num']) ? (int)$_GET['num'] : 0;

// Définir les plages selon le level
switch($level){
    case 0: $min=0; $max=99; break;
    default: $min = 100 * $level; $max = $min + 99; break;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Jeu de Devinette - Level <?php echo $level; ?></title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body class="level<?php echo $level; ?>">

<div class="container">
    <h1>Jeu de Devinette - Level <?php echo $level; ?></h1>
    <p>Devine le nombre entre <strong><?php echo $min . ' et ' . $max; ?></strong> :</p>

    <input type="number" id="guess" placeholder="Ton nombre">
    <button id="checkBtn">Vérifier</button>
    <p id="message"></p>
    

    <div class="level-buttons">
        <a href="level.php?num=<?php echo $level; ?>" class="btn">Jouer</a>
        <a href="level.php?num=<?php echo $level; ?>" class="btn">Rejouer</a>
        <a href="levels.php" class="btn">Voir les niveaux</a>
    </div>
</div>

<script>
const secretNumber = Math.floor(Math.random() * (<?php echo $max - $min + 1; ?>)) + <?php echo $min; ?>;
let essais = 0;

document.getElementById("checkBtn").addEventListener("click", () => {
    const valeur = Number(document.getElementById("guess").value);
    essais++;
    const msg = document.getElementById("message");

    if (valeur === secretNumber) {
        msg.textContent = ` Félicitation ! Le nombre ${valeur} est exact. Trouvé en ${essais} essais !`;
    } else if (valeur < secretNumber) {
        msg.textContent = "Le nombre choisi est inférieur au nombre exact, essaie encore.";
    } else {
        msg.textContent = "Le nombre choisi est supérieur au nombre exact, essaie encore.";
    }
});
</script>

</body>
</html>
