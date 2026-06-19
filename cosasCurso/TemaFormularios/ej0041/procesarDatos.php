<?php 
ini_set('diplay_errors',1);
error_reporting(E_ALL);
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $nombre=htmlspecialchars($_POST["nombre"]);
    $tamano=$_POST["tamano"];
    $color=$_POST["color"];
    $letra=$_POST["tipoLetra"] ?? 'nada';
    if(empty($_POST["nombre"]) || empty($_POST["tamano"]) || empty($_POST["color"]) || empty($_POST["tipoLetra"])){
        echo "<script>
        alert('Error datos vacíos');
        window.location.href='index.html'
        </script>";
    }else{
        if(!is_numeric($tamano)){
        echo "<script>
        alert('Error tamaño no númerico');
        window.location.href='index.html'
        </script>";
        }else{

        echo "<p>".$nombre."</p>";
        echo "<p>".$tamano."</p>";
        echo "<p>".$color."</p>";
        echo "<p>".$letra."</p>";
        // echo var_dump($tamano);
        // $tamanoInt=$tamano+0;

        echo "<p>Mi nombre con estilos </p>";
        echo "<p style='color:$color; font-size:{$tamano}px'>".$nombre."</p>";
        }
    }
}
echo "<a href='index.html'>Volver al formulario</a>"
?>