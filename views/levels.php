 <!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Choisir un niveau</title>
<link rel="stylesheet" href="../public/css/style.css">
</head>
<body class="levels">

<div class="container">
    <h1>Choisis ton niveau</h1>

    <div class="levels-list">
    <?php 
    for ($i = 1; $i <= 10; $i++): 
        $min = 100 * $i;
        $max = $min + 99;
    ?>
    <div class="level-card">
        <p>Level <?php echo $i; ?> (<?php echo $min; ?> - <?php echo $max; ?>)</p>
        <a href="level.php?num=<?php echo $i; ?>" class="btn">Jouer</a>
    </div>
    <?php endfor; ?>
</div>


    <a href="../index.php" class="btn secondary">Retour à l'accueil</a>
</div>
</body>
</html>
