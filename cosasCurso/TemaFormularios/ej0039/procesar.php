<?php 

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $numero=$_POST["numero"];
if(isset($numero) && !empty(trim($numero))){
    // is_numeric también vale
        if(filter_var($numero,FILTER_VALIDATE_INT)!==false && $numero >= 1){
            echo "<h2>Bienvenido dato correcto</h2>";
        } else if(filter_var($numero, FILTER_VALIDATE_INT) 
        === false || $numero < 1){
            echo "<script>
                alert('Error: número inferior a 1');
                window.location.href='index.html';
            </script>";
            exit();
        } else {
            echo "<script>
                alert('Error: debe ser un número válido');
                window.location.href='index.html';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Error: número vacío');
            window.location.href='index.html';
        </script>";
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    echo "<h2>Pares hasta ese número</h2>";
    for($i=1;$i<$numero;$i++){
        if($i%2==0){
    echo "<p>Numero par $i</p>";
        }
    }
    ?>
    <a href="index.html">Volver</a>
</body>
</html>