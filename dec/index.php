<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <style>
    <style>
    /* styling main*/
    * {
        box-sizing: border-box;
          }
          
    body {
            font-family: Arial;
            padding: 10px;
            background: #f1f1f1;
          }
   
    /*paragraphes*/
    p {
        display: inline-block;
        text-align: center;
        color: grey;
        
    }
    
    div p {
        color: gray;
        text-align : right;
        
    }

     /* define the font,letter spacing of h1 in header */
header h1 {
    font-family:'Courier New', Courier, monospace;
    letter-spacing: 10px;
    font-weight: normal;
    padding: 0%;
}


/* define the font of h */
h2 {
        font-family:'Courier New', Courier, monospace;
        font-size: 30px;
        font-weight: bold;
        font-style: normal;
        display: block;
        color: burlywood;
    }
h1 {
        font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif ;
        font-weight: bold;
        display: block;
   
    }
/* style the header*/
.header {
    background-color: white;
    text-align: center;
    height: 100px;
    font-size: 10px;
  
}
/* style span of header*/
span {
    font-family: cursive;
    display: block;
}
     
          /* Create two unequal columns that floats next to each other */
          /* Left column */
          .leftcolumn {   
            float: left;
            width: 75%;
          }
          
          /* Right column */
          .rightcolumn {
            float: left;
            width: 25%;
            background-color: #f1f1f1;
            padding-left: 20px;
          }
          
          /* Clear floats after the columns */
          .row::after {
            content: "";
            display: table;
            clear: both;
          }
          
          
          /* Responsive layout - when the screen is less than 800px wide, make the two columns stack on top of each other instead of next to each other */
          @media screen and (max-width: 800px) {
            .leftcolumn, .rightcolumn {   
              width: 100%;
              padding: 0;
            }
          }

    /*pictures of the column*/
          div.picture {
            margin: 5px;
            border: 1px solid #ccc;
            float: left;
            width: 180px;
            }
    
            div.picture:hover {
            border: 1px solid #777;
            }
    
            div.picture img {
            width: 100%;
            height: auto;
            }
    
            div.desc {
            padding: 15px;
            text-align: center;
            }

    /*style the sidebar*/
    li a {
        display: block;
        color: black;
        padding: 10px 5px;
        text-decoration: none;
        text-align: center;
       
    }
    
    li a:hover {
        background-color: rgb(255, 221, 177);
        padding: 10px 5px;
    }

    
    li {
        float: left;
        border-right: 1px solid white;
    }
    
    ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        overflow: hidden;
        background-color :rgb(246, 214, 239);
        position: sticky;
        
    }
   
    .active {
        background-color: rgb(255, 221, 177);
      
    }

    /*tarifs*/
    /* style the table*/
    table, td, tr, th {
            border: 1px solid ;
            width: 50%;
            border-collapse: collapse;
            padding: 15px;   
            margin: auto;
        }
        thead {
            text-align: center;
            background-color: bisque;
        }
        tr:nth-child(even) {
            background-color: rgb(255, 249, 240);
        }
        caption {
            font-size:35px ;
            font-family: cursive;
            text-decoration: underline;
        }
        
        img {
            margin: auto;
        }
        /* clear the */
        .clearfix {
            content: "";
            clear: both;
            display: table;
            }

        /*nos contacts*/
        body {
            background-color: beige;
            
            width: 100%;
        }
        /* ce que lutilisateur va entrer comme info*/
        input{
            display: block;
            width: 75%;
            height: 40px;
        }
        /* la barre pour envoyer le formulaire*/
        #submit {
            background-color: #4CAF50;
            border: none;
            color: white;
            
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            margin: auto;
            cursor: pointer;
        }

        /* pour la page nos prestation*/
        .lien {
            padding: 10px;
            border: solid 1px burlywood;
            background-color: burlywood;
            float: left;
            text-align: center;
            text-decoration: none;
            color: white;
            width: 200px;
        }
        #nav {
            
        margin-left: 100px;
        }

        .grid-container {
        display: grid;
        grid-template-columns: auto auto ;
        gap: 5px;
        background-color: white;
        padding: 5px;
        }

        .grid-container > div {
        text-align: center;
        margin: auto;
        background-color: white;
        text-align: center;
        padding: 10px 0;
        font-size: 20px;
        }
 /* style the footer*/
        .footer {
    background-color: #F1F1F1;
    text-align: center;
    padding: 10px;
    }

    .icon {
        display: inline-block;
        padding: 50;

    }

    .footer {
        color: azure;
        background-color: rgb(121, 64, 29);
       
        
    }
    
    #fcbk :hover{
        color: rgb(0, 0, 255);
        font-size: 30px;
    }
    #snap :hover {
        color: yellow;
        font-size: 30px;
    }

    #fcbk, #snap {
        color: lightgrey;
    }
    .lienheader {
        text-align:start;
        float: left;
    }

    /**/
    div.gallery {
        border: 1px gray solid;
        margin: 10px;
        width: 300;
        float: left;
        
    }


    div.rediriger {
        padding: 15px;
        text-align: center;
    }

    .devis {
        display: inline-block;
        color: white;
        background-color: goldenrod;
        padding: 15px 15px;
        text-decoration: none;
        margin:auto;
        text-align: center;
        width: 10;
        
        
    }

    main {
        background-color: beige;
        text-align: center;
    }


    @media screen and (max-width: 500px) {
    .sidebar a {
    float: none;
    display: block;
    text-align: left;
  }
  
  .sidebar-right {
    float: none;
  }
}
          </style>

</style>
</head>
<body>
<div class="header">
    <header>
        <h1>patisserie <span>YLOLYS</span> Metz</h1>
   </header>
    </div>
    
    
<nav>
<ul>
	<li class="active"><a href="index.php?p=acceuil">acceuil</a></li>
	<li><a href="index.php?p=nos_prestation">nos prestations</a></li>
	<li><a href="index.php?p=Contact">Contact</a></li>
	<li><a href="index.php?p=Nos_tarifs">Nos tarifs</a></li>
</ul>
</nav>

<main>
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

<footer class="footer">

<h3>informations</h3>
<p>Spécialiste du cake design et gâteau personnalisé 
    sur mesure pour votre évenement à Toulouse, Un jour, 
    un gâteau réalise pour vous des gâteaux uniques.</p>

<h3>reseaux sociaux</h3>

<a href="https://www.facebook.com" id="fcbk"><i class="material-icons">facebook</i></a>
<a href="https://www.snapchat.com" id="snap"><i class="material-icons">snapchat</i></a>

<p style="display: block;">suivez nous pour ne rien manquer &nbsp;!</p>


</footer>
</body>
</html>