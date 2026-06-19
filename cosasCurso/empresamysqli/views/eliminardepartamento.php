<html>
<head>
        <title>ELIMINAR DEPARTAMENTO RESULTADO</title>
        <link href="../css/formulario.css" rel="stylesheet">
</head>
<body>
        <div class="testbox">
<?php
if (!isset($_GET["id"])) {
    echo "No se ha podido borrar porque no hay id";
}
else {
        $id = $_GET["id"];
        require_once '../dao/DepartamentoDAO.php';
        //validar los datos
		$dpoDAO=new DepartamentoDAO();
		$resultado = $dpoDAO->borrar($id);
        if ($resultado){
            //eliminado con exito
            echo "Eliminado con exito<br>";
        }
        else {
            echo "Error al eliminar el registro";
        }
   }
    ?>

    <a href="principaldepartamentos.php"  class="button">Volver</a>
    </div>
</body>
</html>
