<!DOCTYPE html>
<html>
<head>
    <title>Triangle Rectangle</title>
</head>
<body>
    <h1>Triangle Rectangle en PHP</h1>

    <?php
    // Paramètre pour la taille du triangle
    $taille = 5;

    // Boucle pour générer le triangle
    for ($i = 1; $i <= $taille; $i++) {
        // Boucle imbriquée pour afficher les étoiles
        for ($j = 1; $j <= $i; $j++) {
            echo "*";
        }
        echo "<br>"; // Passage à la ligne pour créer le triangle
    }
    ?>
</body>
</html>
