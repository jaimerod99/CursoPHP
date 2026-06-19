<html>
        <head>
                <title>ALTA DEPARTAMENTO RESULTADO</title>
                <link href="css/formulario.css" rel="stylesheet">
        </head>
        <body>
		<div class="testbox">
<?php
if (!empty($_POST['id']) && !empty($_POST['nombre'])) {
		require_once '../dao/DepartamentoDAO.php';
		$dpo=new Departamento($_POST['id'],$_POST['nombre']);
        //validar los datos
		$dpoDAO=new DepartamentoDAO();
		$resul = $dpoDAO->insertar($dpo);
		if ($resul){
			//OK
			echo "Alta con exito <br/><br/>";
			echo "Los datos introducidos son:<br/><br/>";
    		echo "Id: "   				.$dpo->getId()				."<br/>";
    		echo "Nombre:" 				.$dpo->getNombre() 			."<br/>";
    	}
		else {
			//HA FALLADO LA INSERT
			echo "Error en el alta<br>";
		}
	}	
		?>
        <a href="principaldepartamentos.php"  class="button">Volver</a>
		</div>
    </body>
</html>
   