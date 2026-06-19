<?php
// ini_set('display_errors',1);
// error_reporting(E_ALL);
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $tipoVivienda=$_POST["vivienda"];
    $zonaVivienda=$_POST["zona"];
    $direccionVivienda=trim($_POST["direccion"]);
    $numHabitaciones=$_POST["habitaciones"];
    $precioVivienda=$_POST["precio"];
    $tamanoVivienda=$_POST["tamano"];
    $extrasVivienda=$_POST["extras"] ?? ['nada'];
    $observaciones=$_POST["observaciones"];
    if(empty($direccionVivienda) || empty($numHabitaciones) || empty($precioVivienda) || empty($tamanoVivienda)){
        echo "<script>
        alert('No se permiten datos vacíos como vivienda, numero de habitaciones, precio o tamaño');
        window.location.href='index.html';
        </script>";
        exit();
    }else{
        if(!is_numeric($precioVivienda)){
               echo "<script>
        alert('El precio vivienda debe ser numérico');
        window.location.href='index.html';
        </script>";
        exit();

        }else if(!is_numeric($tamanoVivienda)){
        echo "<script>
        alert('El tamaño de la vivienda debe ser numérico');
        window.location.href='index.html';
        </script>";
        exit();
        }else{
            echo "<h1>Alta de vivienda</h1>";
            echo "<h2>Los datos introducidos son:</h2>";
            echo "<p>El tipo de vivienda es $tipoVivienda</p>";
            echo "<p>La zona selecciona es $zonaVivienda</p>";
            echo "<p>La dirección introducida es $direccionVivienda</p>";
            echo "<p>Su precio es $precioVivienda €</p>";
            echo "<p>Extras:".implode(',',$extrasVivienda)."</p>";
            echo "<p>Observaciones: $observaciones</p>";
        }
    }
    // echo $tipoVivienda;
    //   echo implode(", ", $extrasVivienda);
}
echo "<a href='index.html'>Volver al formulario</a>";

?>