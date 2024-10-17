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
    <a href="#citation"><u>Citation</u></a>
    <a href="#texte"><u>Texte particulier</u></a>
    <a href="#ASCII"><u>ASCII</u></a>
    <a href="#liens"><u>Liens</u></a>
    <a href="#image"><u>Image</u></a>
    <a href="#tableau"><u>Tableau</u></a>
</nav>
<main style="border:black thin dashed; margin-bottom:1em">
<?php

if(isset($_GET['p']))                                
    $citation=$_GET['p'].".html";
    if(file_exists($fichier)) include($fichier);
    else echo "Problème : ".$fichier." n'existe pas";  


?>


?>
</main>
<footer style="border:black thin dashed; margin-bottom:1em">
    Copyleft Emmanuel Nauer
</footer>
</body>
</html>