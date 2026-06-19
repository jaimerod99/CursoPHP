<html>
    <head>
        <title>ACTUALIZAR EMPLEADO</title>
        <link href="../css/formulario.css" rel="stylesheet">
    </head>
    <body>
        <div class="testbox">
            <h1>Actualizar Empleado</h1>
<?php
   if (!empty($_GET)) {
    include '../dao/EmpleadoDAO.php';
    $empDAO=new EmpleadoDAO();
    $empleado = $empDAO->buscarPorDni($_GET["dni"]);
    if (!$empleado) 
    {
            echo ("ERROR: No hay resultados para ese DNI");
    }
    else 
    {
        //echo "La select fue bien";
        ?> 
        <form action="modificarempleadoresul.php" method="POST">
                        <label for="dni">Dni:</label>
                        <br>
                            <input  name="dni" value="<?php echo $empleado->getDni() ?>" placeholder="dni" type="text" readonly>
                        <br>
                        <label for="nombre">Nombre:</label>
                        <br>
                            <input name="nombre" value="<?php echo $empleado->getNombre() ?>" placeholder="Nombre" type="text"  id="nombre" required>
                        <br>
                        <label for="apellidos">Apellidos:</label>
                        <br>
                            <input name="apellidos" value="<?php echo $empleado->getApellidos() ?>" placeholder="Apellidos" type="text"  id="apellidos" required>
                        <br>
                        <label for="edad">Edad:</label>
                        <br>
                            <input value="<?php echo $empleado->getEdad() ?>" placeholder="Edad" type="text" name="edad" id="edad" required>
                        <br>
                        <label for="iddepartamento">Departamento:</label>
                        <br>
                        <select name="iddepartamento">
                            <?php
                            //leer todos los departamentos
                            include_once '../dao/DepartamentoDAO.php';
                            $dpoDAO=new DepartamentoDAO();
                            $result = $dpoDAO->leerTodos();
                            foreach($result as $item): ?>
                                <option value="<?php echo $item["id"] ?>" 
                                    <?php echo ($item["id"] == $empleado->getIddepartamento()) ? "selected='selected'": "" ?> >
                                    <?php echo $item["nombre"] ?>
                                </option>
                            <?php endforeach; ?>     
                        </select>	
                        <br>
                        <br>
                        <input type="submit" value="Modificar">
                        <br>
        </form>       
 <?php  
    }
}
    elseif (!empty($_POST)){
            echo "Enviado por POST";
           
        }
?>
        <a href="principalempleados.php" class="button">Volver</a>
     </div>
</body>
</html>
       
  