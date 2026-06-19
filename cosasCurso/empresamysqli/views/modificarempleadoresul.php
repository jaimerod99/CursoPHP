<html>
        <head>
            <title>ACTUALIZAR EMPLEADO RESULTADO</title>
            <link href="../css/formulario.css" rel="stylesheet">
        </head>
        <body>
        <div class="testbox">
<?php
//if (!empty($_POST)) var_dump($_POST);
if (!empty($_POST['dni']) && !empty($_POST['nombre']) && !empty($_POST['apellidos'])) {
    //MODIFICACION
    require_once '../dao/EmpleadoDAO.php';
    $empleado=new Empleado($_POST['dni'],$_POST['nombre'],$_POST['apellidos'],$_POST['edad'],$_POST['iddepartamento']);
    //validar los datos
    $empleadoDAO=new EmpleadoDAO();
    $resultado = $empleadoDAO->modificar($empleado);
    if ($resultado)
    {
        //OK
        echo "Modificación con exito <br/><br/>";
        echo "Los datos modificados son:<br/><br/>";
        echo "Dni: "   				.$_POST['dni']."<br/>";
        echo "Nombre:" 				.$_POST['nombre'] ."<br/>";
        echo "Apellidos: "   		.$_POST['apellidos'] ."<br/>";
        echo "Edad:"				.$_POST['edad']. "<br/>";
        echo "Departamento: "     	.$_POST['iddepartamento']. "<br/>";
    }
    else {
        echo "Error en la modificación <br>";
    }
}
?>
           <a href="principalempleados.php"  class="button">Volver</a>
        </div>
    </body>
</html>
