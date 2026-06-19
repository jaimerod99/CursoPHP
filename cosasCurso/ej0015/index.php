<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lanzamiento de dados</title>
</head>
<body>
    <h3>Actualice la página para mostrar una nueva tirada</h3>
    <?php 
     $num1=rand(1,6);
     $num2=rand(1,6);
     switch($num1){
        case 1:
            $img1="cara$num1.png";
            break;
        case 2:
            $img1="cara$num1.png";
            break;
        case 3:
            $img1="cara$num1.png";
            break;
        case 4:
            $img1="cara$num1.png";
            break;
        case 5:
            $img1="cara$num1.png";
            break;
        case 6:
            $img1="cara$num1.png";
            break;
     };
     switch($num2){
        case 1:
            $img2="cara$num2.png";
            break;
        case 2:
            $img2="cara$num2.png";
            break;
        case 3:
            $img2="cara$num2.png";
            break;
        case 4:
            $img2="cara$num2.png";
            break;
        case 5:
            $img2="cara$num2.png";
            break;
        case 6:
            $img2="cara$num2.png";
            break;
     };
      echo "<div style='display:flex'>
      <div id='dado1' style='background-color:blue;padding:90px'><img src='./img/$img1'/></div>
      <div id='dado2' style='background-color:green;padding:90px'><img src='./img/$img2'/></div>
      
      
      </div>";
      $resultado=$num1+$num2;
      echo "<h2 style='border:3px solid black;width:fit-content;padding:3px'>Total ($resultado)</h2>"
    ?>
    <?php if($resultado >8):?>
        <h3>Número grande</h3>
    <?php endif;?>
    <?php if($resultado <=8):?>
        <h3>Número pequeño</h3>
    <?php endif;?>
</body>
</html>