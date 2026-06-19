<html>
    <head>
        <title>ACTUALIZAR DEPARTAMENTO</title>
        <link href="../css/formulario.css" rel="stylesheet">
    </head>
    <body>
        <div class="testbox">
            <h1>Actualizar Departamento</h1>
<?php
   if (!empty($_GET)) {
    $id = $_GET["id"];
    include '../dao/DepartamentoDAO.php';
    $dpoDAO=new DepartamentoDAO();
    $departamento = $dpoDAO->buscarPorId($id);
    
    if (!$departamento) {
            echo ("ERROR: No hay resultados para ese id");
        }
    else {
        //echo "La select fue bien";
        ?> 
        <form action="modificardepartamentoresul.php" method="POST">
                        <label for="id">Id:</label>
                        <br>
                            <input  name="id" value="<?php echo $departamento->getId() ?>" placeholder="id" type="text" readonly>
                        <br>
                        <label for="nombre">Nombre:</label>
                        <br>
                            <input name="nombre" value="<?php echo $departamento->getNombre()?>" placeholder="Nombre" type="text"  id="nombre" required>
                        <br>	
                        <br>
                        <input type="submit" value="Modificar" class="button">
                        <br>
        </form>
           
 <?php  
    }   
    }
    elseif (!empty($_POST)){
            echo "Enviado por POST";
           
        }
?>
        <a href="principaldepartamentos.php" class="button">Volver</a>
     </div>
</body>
</html>
       
  