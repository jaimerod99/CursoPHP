<?php
require_once'./Models/Alumno.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $nombre = $_POST['nombre'] ?? "sin nombre";
    $rol = $_POST['rol'] ?? "sin rol";
    $email = $_POST['email'] ?? "sin email";
    $edad = $_POST['edad'] ?? 0;
    
    $nuevoAlumno=new Alumno($nombre,$rol,$email,$edad);
    array_push($_SESSION["alumnos"],$nuevoAlumno);
    header('Location:index.php');
    exit();
}
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Crear Alumno</title>
        <link rel="stylesheet" href="./css/estilos.css">

    </head>
    <body>
        <h1>Crear alumno</h1>
        <form method="POST" action="">
            <p><label for="nombre">Nombre</label><input type="text" name="nombre" id="nombre"></p>
            <p><label for="rol">Rol</label>
                <select name="rol">
                    <option value="medico">Medico</option>
                    <option value="enfermero">Enfermero</option>
                    <option value="cirujano">Cirujano</option>
                    <option value="administrativo">Administrativo</option>

                </select>
            </p>
            <p><label for="email">Email</label><input type="email" name="email" id="email"></p>
            <p><label for="edad">Edad</label><input type="number" name="edad" id="edad"></p>
            <button type="submit" name="accion" value="enviar">Enviar</button>
        </form>

        <a href="index.php" class="btn">Volver</a>
    </body>
</html>
