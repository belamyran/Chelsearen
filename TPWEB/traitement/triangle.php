<!DOCTYPE html>
<html>
<head>
    <title>Triangle Rectangle</title>
</head>
<body>
    <h1>Triangle Rectangle en PHP</h1>

    <?php
    // Paramètre pour la taille du triangle
    
    if(isset($_GET["taille"])) $taille=$_GET["taille"]; else $taille=0;;

    if ($taille > "20") {
        echo "Triangle trop grand!";
      }
      elseif ($taille == "0") {
        echo "10"
      }
      else {

    // Boucle pour générer le triangle
        for ($i = 1; $i <= $taille; $i++) {
        // Boucle imbriquée pour afficher les étoiles
        for ($j = 1; $j <= $i; $j++) {
            echo "*";
        }
        echo "<br>"; // Passage à la ligne pour créer le triangle
        }
    }
    ?>
</body>
</html>
