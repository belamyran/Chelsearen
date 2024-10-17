<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
  /* On small screens, set height to 'auto' for sidenav and grid */
  @media screen and (max-width: 767px) {
      .side {
        height: auto;
        padding: 15px;
      }
      .row.content {height: auto;} 
    }
  * {
    box-sizing: border-box;
    padding:0;
    
  }
  
  /* Style the body */
       
  body {
    font-family: Arial;
    background: beige;
    width:100%;
   }
  
   main {
    text-align: center;
    }
  
  
     /*paragraphes*/
    p {
      display: block;
      text-align: center;
      color: grey;
      }
  
  /* Header/logo Title */
  .header {
    background-image: url('4.JPG')
    padding: 150px;
    text-align: center;
    background: white;
    color: black;
  }
  
  /* Increase the font size of the heading */
  .header h1 {
    font-size: 30px;
    font-family:'Courier New', Courier, monospace;
    letter-spacing: 10px;
    font-weight: normal;
    padding: 0;
  }
  
  span {
    font-family: cursive;
    display: block;
      }
  
  /* Sticky navbar*/
  .navbar {
    overflow: hidden;
    background-color: rgb(121, 64, 29);
    position: sticky;
    position: -webkit-sticky;
    top: 0;
  }
  
  /* Style the navigation bar links */
  .navbar a {
    float: left;
    display: block;
    color: white;
    text-align: center;
    padding: 14px 20px;
    text-decoration: none;
  }
  
  
  /* Right-aligned link */
  .navbar a.right {
    float: right;
  }
  
  /* Change color on hover */
  .navbar a:hover {
    background-color: #ddd;
    color: black;
  }
  
  /* Active/current link */
  .navbar a.active {
    background-color: #666;
    color: white;
  }
  
  /* Column container */
  .row {  
    display: -ms-flexbox; 
    display: flex;
    -ms-flex-wrap: wrap; 
    flex-wrap: wrap;
  }
  
  /* Create two unequal columns that sits next to each other */
  /* Sidebar/left column */
  
  
  /* Main column */
  .main {   
    /*-ms-flex: 70%; 
    flex: 70%;*/
    width:70%;
    background-color: beige;
    padding: 20px;
  }
  
   /* Responsive layout for column */
   @media screen and (max-width: 700px) {
    .row {   
     /* flex-direction: column;*/
     width: 100%;
    }
  }
  
 
  /* Responsive layout for navbar */
  @media screen and (max-width: 400px) {
    .navbar a {
      float: none;
      width: 100%;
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
      width:100%;
    height: auto;
    }
    div.desc {
     padding: 15px;
    text-align: center;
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
    background-color:rgb(121, 64, 29);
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
         
  .grid-container {
    display: grid;
    grid-template-columns: auto auto ;
    gap: 5px;
    background-color: beige;
    padding: 5px;
    }
  
  .grid-container > div {
    text-align: center;
    background-color:beige;
    text-align: center;
    padding: 10px 0;
    font-size: 20px;
    }
  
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
          /* clear the floats */
  .clearfix {
    content: "";
    clear: both;
    display: table;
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

   /*shaking image*/
   #shake :hover {
  animation:  0.5s;
  animation-iteration-count: infinite;
}

@keyframes shake {
  0% { transform: translate(1px, 1px) rotate(0deg); }
  10% { transform: translate(-1px, -2px) rotate(-1deg); }
  20% { transform: translate(-3px, 0px) rotate(1deg); }
  30% { transform: translate(3px, 2px) rotate(0deg); }
  40% { transform: translate(1px, -1px) rotate(1deg); }
  50% { transform: translate(-1px, 2px) rotate(-1deg); }
  60% { transform: translate(-3px, 1px) rotate(0deg); }
  70% { transform: translate(3px, 1px) rotate(-1deg); }
  80% { transform: translate(-1px, -1px) rotate(1deg); }
  90% { transform: translate(1px, 2px) rotate(0deg); }
  100% { transform: translate(1px, -2px) rotate(-1deg); }
}

 /* styling the form */
 textarea {
           background-color: rgb(246, 214, 239);
           }
           
           form {
           max-width: 600px;
           margin: auto;
           }
           
           label {
           display: block;
           margin-bottom: 8px;
           }
           
           input,
           select {
           border-bottom: solid 3px rgb(246, 214, 239);
           width: 100%;
           padding: 8px;
           margin-bottom: 16px;
           box-sizing: border-box;
           }
           
           button {
           background-color: grey;
           color: white;
           padding: 10px 15px;
           border: outset;
           border-radius: 16px;
           cursor: pointer;
           }
           
           button:hover {
           background-color: #4CAF50;
           }
           
           
           p::first-letter {
           font-size: larger;
           color: rgb(125, 100, 100);
           }
           

  
  </style>
</head>
<body>
<div class="header" >
    <header>
        <h1>patisserie <span>YLOLYS</span> Metz</h1>
   </header>
    </div>
    <img src="4.JPG" alt="">
    
    

    <nav class="navbar navbar-expand-md bg-dark navbar-dark">
    <a class="navbar-brand" href="#">
        <img src="images/logo.jpg" alt="logo" style="width:40px;">
      </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="index.php?p=acceuil">Acceuil</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?p=nos_prestation">Nos Prestations</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?p=tarif">Tarifs</a>
      </li> 
      <li class="nav-item">
        <a class="nav-link" href="index.php?p=contact">Contact</a>
      </li>   
    </ul>
  </div>  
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

<a target="_self" href="https://www.facebook.com" id="fcbk"><i class="material-icons">facebook</i></a>
<a target="_self" href="https://www.snapchat.com" id="snap"><i class="material-icons">snapchat</i></a>

<p>suivez nous pour ne rien manquer &nbsp;!</p>


</footer>
</body>
</html>