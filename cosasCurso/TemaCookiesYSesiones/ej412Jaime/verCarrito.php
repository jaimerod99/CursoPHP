
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table><tbody>
    <tr><td>Objeto</td><td>Valor</td><tr>
        <?php 
ini_set('display_errors',1);
error_reporting(E_ALL);
session_start();
 foreach($_SESSION['carrito'] as $objeto){
   

    echo "<tr><td>".$objeto[0]."</td><td>".$objeto[1]."</td></tr>";
    

} 

?>
    </tbody></table>
<a href='index.php'>Volver</a>
</body>
</html>