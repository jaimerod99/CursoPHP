<?php 
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $nombre=filter_var($_POST["nombre"],FILTER_SANITIZE_STRING);
    $correo=$_POST["correo"];
    $contrasena=$_POST["contraseña"];
    $contrasenaConfirmar=$_POST["confirmar_contraseña"];
    if(empty($nombre) || empty($correo) || empty($contrasena) || empty($contrasenaConfirmar)){
        echo "<script>
        alert('No se permite datos vacíos');
        window.location.href='index.html';
        </script>";

    }else{
          if(is_numeric($nombre) ){
         echo "<script>
        alert('No se permiten números en el nombre');
        window.location.href='index.html';
        </script>";
        }else if(filter_var($correo,FILTER_VALIDATE_EMAIL)===false){
           echo "<script>
        alert('Correo incorrecto');
        window.location.href='index.html';
        </script>";

         }else if(strcmp($contrasena,$contrasenaConfirmar)==1){
              echo "<script>
        alert('Contraseñas diferentes');
        window.location.href='index.html';
        </script>";
         }else{
            echo "<h2>Entraste</h2>";
         }
    }
    
   
}
echo "<a href='index.html'>Volver</a>"
?>