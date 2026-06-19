<html>
        <head>
                <title>ACTUALIZAR DEPARTAMENTO RESULTADO</title>
                <link href="../css/formulario.css" rel="stylesheet">
        </head>
        <body>
        <div class="testbox">
<?php
//if (!empty($_POST)) var_dump($_POST);
if (!empty($_POST['id']) && !empty($_POST['nombre']) ) {
  
    //MODIFICACION
    require_once '../dao/DepartamentoDAO.php';
    $dpo=new Departamento($_POST['id'],$_POST['nombre']);
    //validar los datos
    $dpoDAO=new DepartamentoDAO();
    $result = $dpoDAO->modificar($dpo);
    if ($result){
        //OK
        echo "Modificación con exito <br/><br/>";
        echo "Los datos modificados son:<br/><br/>";
        echo "Nombre:" .$_POST['nombre'] ."<br/>";
    }
    else {
        echo "Error en la modificación <br>";
    }
}
?>
        <a href="principaldepartamentos.php"  class="button">Volver</a>
    </div>
</body>
</html>
