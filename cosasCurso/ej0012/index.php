<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Círculo con CSS</title>
  <style>
    .circulo {
      width:  200px  ;       /* ancho */
      height:  100px;     /* alto */
      background-color: red; /* color del círculo */
      border-radius: 50%;    /* hace que el div sea circular */
    }
    body{
        background-color:#48e;
    }
  </style>
</head>
<body>
    <?php 
    $numRed=rand(0,255);
    $numVer=rand(0,255);
    $numAzul=rand(0,255);
    echo "<style>
    .circulo{
    background-color:rgb($numRed,$numVer,$numAzul);
    }
    </style>";
    ?>
  <div class="circulo"></div>
</body>
</html>
