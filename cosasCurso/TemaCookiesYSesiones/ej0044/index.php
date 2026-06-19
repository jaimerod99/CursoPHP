
<html>
<head>
   <title>Ejercicio401 Cookies cambio color fondo </title>
</head>
<?php 
// if($_SERVER["REQUEST_METHOD"]==="POST"){

   
//     setcookie("color_preferido",$_POST['color'],time()+(24*60*60));
//      $colorRecibido=$_COOKIE["color_preferido"];
    
    
// }else{
//      // no es la primera vez que entra hoy
//     if(isset($_COOKIE['color_preferido'])){
//         $colorRecibido=$_COOKIE["color_preferido"];
//     }else{
//             // Primera vez que entra hoy, no existe cookie
//     $colorRecibido="#f82";

//     }


   
// }
// Leer la cookie ANTES de cualquier posible escritura
$colorRecibido = isset($_COOKIE['color_preferido']) ? $_COOKIE['color_preferido'] : '#f82';

if($_SERVER["REQUEST_METHOD"] === "POST"){
    // Establecer la nueva cookie
    setcookie("color_preferido", $_POST['color'], time() + (24 * 60 * 60));
    
    // Usar el valor del POST inmediatamente para la visualización actual
    $colorRecibido = $_POST['color'];
}
?>
<body style="background-color:<?php echo htmlspecialchars($colorRecibido); ?>;">
<form action="index.php" method="post">
  Elige un color de fondo:
  <br>
  <p>El color elegido es <?php echo $colorRecibido; ?></p>
  <select name="color">
    <option value="gray" <?php if($colorRecibido=="gray") echo "selected";?>>Gris</option>

  <option value="green" <?php if($colorRecibido=="green") echo "selected";?>>Verde</option>
  <option value="red" <?php if($colorRecibido=="red") echo "selected";?>>Rojo</option>
  <option value="blue" <?php if($colorRecibido=="blue") echo "selected";?>>Azul</option>

 
  </select>
  <input type="submit" value="Enviar">
  </form>
</body>
  </html>
