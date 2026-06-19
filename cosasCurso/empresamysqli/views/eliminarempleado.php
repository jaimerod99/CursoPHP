<html>
<head>
        <title>ALTA EMPLEADO RESULTADO</title>
        <link href="../css/formulario.css" rel="stylesheet">
</head>
<body>
        <div class="testbox">
<?php
if (!isset($_GET["dni"])) {
    echo "No se ha podido borrar porque no hay dni";
}
else {
        $dni = $_GET["dni"];
        require_once '../dao/EmpleadoDAO.php';
        //validar los datos
		$empleadoDAO=new EmpleadoDAO();
		$resultado = $empleadoDAO->borrar($dni);
        if ($resultado){
            //eliminado con exito
            echo "Eliminado con exito<br>";
        }
        else {
            echo "Error al eliminar el registro";
        }
   }
    ?>

    <a href="principalempleados.php"  class="button">Volver</a>
    </div>
</body>
</html>
