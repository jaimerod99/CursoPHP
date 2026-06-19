<?php
require_once'./Models/Alumno.php';
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!empty($_GET)) {
    $idModificar = $_GET['id'];
    foreach ($_SESSION['alumnos'] as $key => $alumno) {
        if ($alumno->getId() == $idModificar) {
            $alumnoModificar = $alumno;
        }
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
    $idMod = $_POST['idOculto'];
    $nombreMod=$_POST['nombre'] ?? "sin nombre";
    $rol=$_POST['rol'];
    $email=$_POST['email']??"sin email";
    $edad=$_POST['edad']?? 0;
    foreach($_SESSION['alumnos'] as $key=>$alumno){
        if($alumno->getId()==$idMod){
            $alumno->setNombre($nombreMod);
            $alumno->setRol($rol);
            $alumno->setEmail($email);
            $alumno->setEdad($edad);
            header('Location:index.php');
            exit();
        }
    }
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Modificar Alumno</title>
        <link rel="stylesheet" href="./css/estilos.css">

    </head>
    <body>
        <h1>Modificar alumno</h1>
        <form method="POST" action="">
            <input type="text" name="idOculto" id="idOculto" hidden value="<?php echo $alumnoModificar->getId(); ?>">

            <p><label for="nombre">Nombre</label><input type="text" name="nombre" id="nombre" value="<?php echo $alumnoModificar->getNombre(); ?>"></p>
            <p><label for="rol">Rol</label>
                <select name="rol">
                    <option value="medico" <?php echo($alumnoModificar->getRol() == "medico") ? "selected" : ""; ?>>Medico</option>
                    <option value="enfermero" <?php echo($alumnoModificar->getRol() == "enfermero") ? "selected" : ""; ?>>Enfermero</option>
                    <option value="cirujano" <?php echo($alumnoModificar->getRol() == "cirujano") ? "selected" : ""; ?>>Cirujano</option>
                    <option value="administrativo" <?php echo($alumnoModificar->getRol() == "administrativo") ? "selected" : ""; ?>>Administrativo</option>

                </select>
            </p>
            <p><label for="email">Email</label><input type="email" name="email" id="email" value="<?php echo $alumnoModificar->getEmail(); ?>"></p>
            <p><label for="edad">Edad</label><input type="number" name="edad" id="edad" value="<?php echo $alumnoModificar->getEdad(); ?>"></p>
            <button type="submit" name="accion" value="enviar">Enviar</button>
        </form>

        <a href="index.php" class="btn">Volver</a>
    </body>
</html>
