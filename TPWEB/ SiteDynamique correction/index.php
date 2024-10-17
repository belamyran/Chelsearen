<!DOCTYPE html>
<html lang="fr">

<head>
      <title>Un peu de mise en forme</title>
	  <meta charset="utf-8" />
	  <style> 
      	table, tr, td, th {border: black solid thin;}
     </style>
</head>

<body>


<header style="border: black thin dashed; margin-bottom: 1em" >
<img src="Images/LogoUL.jpg" alt="Logo de l'université de Lorraine" />
<h1>Un peu de mise en forme</h1>
</header>


<nav style="border: black thin dashed; margin-bottom: 1em">
<ul>
	<li><a href="index.php?p=citation">Citation</a></li>
	<li><a href="index.php?p=texte">Texte</a></li>
	<li><a href="index.php?p=ascii">ASCII</a></li>
	<li><a href="index.php?p=liens">Liens</a></li>
	<li><a href="index.php?p=image">Images</a></li>
	<li><a href="index.php?p=tableau">Tableau</a></li>
	<li><a href="index.php?p=lorraine">Carte cliquable</a></li>
	<li><a href="index.php?p=formulaire">Formulaire</a></li>
</ul>
</nav>


<main style="border: black thin dashed; margin-bottom: 1em">
<?php
  if (isset($_GET['p'])) {
	  $fichier="include/".$_GET['p'].'.html';
	  if(file_exists($fichier)) 
        include($fichier);
	  else
		  echo "Erreur 404: la page demandée n'existe pas";
	  }
  else include('include/citation.html');

?>
</main>


<footer style="border: black thin dashed; margin-bottom: 1em">
&copy; Copyleft Emmanuel Nauer  


</footer>


</body>
</html>