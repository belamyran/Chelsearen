<!DOCTYPE html>
<html lang="fr">
<head>
    <style> 
        table, tr, td, th {border : black solid thin ;}
    </style>
    <meta charset="utf-8">
    <title>tableau</title>
</head>
<body>
<header style="border:black thin dashed; margin-bottom:1em" >
    <img src="LogoUL.jpg" alt="universite de lorraine">
    <h1>Un peu de mise en forme</h1>
</header>
<nav style="border:black thin dashed; margin-bottom:1em">
    <a href="index.php?p=citation">Citation</a>
    <a href="index.php?p=texte"><u>Texte particulier</u></a>
    <a href="index.php?p=ASCII"><u>ASCII</u></a>
    <a href="index.php?p=liens"><u>Liens</u></a>
    <a href="index.php?p=image"><u>image</u></a>
    <a href="index.php?p=tableau"><u>Tableau</u></a>
</nav>
<main style="border:black thin dashed; margin-bottom:1em">
<?php

if (isset($_GET['p'])) {
    $page = $_GET['p'];
    $fichier = "include/$page.html";

    if (file_exists($fichier)) {
        include($fichier);
    } else {
        echo 'Erreur 404 : la page demandée n\'existe pas';
    }
}


?>



</main>
<footer style="border:black thin dashed; margin-bottom:1em">
    Copyleft Emmanuel Nauer
</footer>
</body>
</html>