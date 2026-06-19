<?php 
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);
// subir archivo no debería entrar en examen
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if( isset($_POST['accion']) && $_POST['accion']==="enviar"){
        // print_r($archivo);
        $tiposPermitidos = [ 'text/plain',           //  .txt
            'text/x-ini',           //  .ini
            'application/octet-stream', //  .cfg
            'text/ini',             //  .ini
            'text/cfg'              //  .cfg];
    ];
        if(isset($_FILES['archivo']) && $_FILES['archivo']['error']==0){
        $archivo=$_FILES['archivo'];

        if(!in_array($archivo['type'],$tiposPermitidos)){
             echo "<script>
            alert('Error de tipo de archivo');
            window.location.href='index.php';
            </script>";
            exit();
            // print_r($archivo['type']);
        }

        $directorioDestino='config/';
        $ubicacionFinal=$directorioDestino.basename($_FILES['archivo']['name']);

        if(move_uploaded_file($_FILES['archivo']['tmp_name'],$ubicacionFinal)){
            echo "<script>
            alert('Archivo subido correctamente');
            window.location.href='index.php';
            </script>";
            exit();
        }else{
            echo "<script>
            alert('Error al subir el archivo');
            window.location.href='index.php';
            </script>";
            exit();

        }
        }else{
              echo "<script>
            alert('Error al subir el archivo');
            window.location.href='index.php';
            </script>";
            exit();
        }
  
    }else if(isset($_POST['accion']) && $_POST['accion']=="leer"){
         $archivo = './config/prueba.txt';
    
   
    if(file_exists($archivo)) {
        $_SESSION['archivo'] = $archivo;
        $_SESSION['contenido'] = file_get_contents($archivo); 

    } else {
        $_SESSION['contenido'] = "El archivo no existe";
    }
    
    header('Location:index.php');
    exit();

    }else if(isset($_POST['accion']) && $_POST['accion']=="escribir"){
        $texto=$_POST['textoAgregar'] . "\n";
        $archivo='./config/prueba.txt';
        $fichero=fopen($archivo,"a");
        $fichero2=fopen($archivo,"r");
        $ultimaLinea;
        
        if($fichero){
            fwrite($fichero,$texto);
            // fclose($fichero);
        
        }
         while(!feof($fichero2)){
            $ultimaLinea=fgets($fichero2);
        };
        if($ultimaLinea!=="VERSION"){
            $textoFin="VERSION"."\n" ;
             fwrite($fichero,$textoFin);
            fclose($fichero);
        }
        
    }else{
              echo "<script>
            alert('Error al subir el archivo');
            window.location.href='index.php';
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
    <a href="index.php">Volver</a>
</body>
</html>