<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Círculo con CSS</title>
  <style>
    .circulo {
      width:  200px  ;       /* ancho */
      height:  200px;     /* alto */
      background-color: red; /* color del círculo */
      border-radius: 50%;    /* hace que el div sea circular */
    }
    body{
        background-color:#48e;
        display:flex;
    }
  </style>
</head>
<body>
    <?php 
    $i=1;
    while($i<=4){
      $numRed=rand(0,255);
      $numVer=rand(0,255);
      $numAzul=rand(0,255);
      echo "<style>
      .circulo$i{
      background-color:rgb($numRed,$numVer,$numAzul);
      }
      </style>";
      $i++;
      echo "<div class='circulo circulo$i'></div>";
    }
 
  
    ?>
  
</body>
</html>
