<html>
        <head>
                <title>ALTA EMPLEADO RESULTADO</title>
                <link href="../css/formulario.css" rel="stylesheet">
        </head>
        <body>
		<div class="testbox">
<?php
if (!empty($_POST['dni']) && !empty($_POST['nombre']) && !empty($_POST['apellidos'])) {
		require_once '../dao/EmpleadoDAO.php';
		$empleado=new Empleado($_POST['dni'],$_POST['nombre'],$_POST['apellidos'],$_POST['edad'],$_POST['iddepartamento']);
		//1_validar los datos
		//2_alta en la BBDD
		$empleadoDAO=new EmpleadoDAO();
		$resul = $empleadoDAO->insertar($empleado);
        //ALTA EN LA BASE DE DATOS
		if ($resul){
			//OK
			echo "Alta con exito <br/><br/>";
			echo "Los datos introducidos son:<br/><br/>";
    		echo "Dni: "   				.$_POST['dni']				."<br/>";
    		echo "Nombre:" 				.$_POST['nombre'] 			."<br/>";
    		echo "Apellidos: "   		.$_POST['apellidos'] 		."<br/>";
    		echo "Edad:"				.$_POST['edad']				."<br/>";
    		echo "Departamento: "     	.$_POST['iddepartamento']	."<br/>";
		}
		else {
			//HA FALLADO LA INSERT
			echo "Error en el alta<br>";
		}
	}	
		?>
        <a href="principalempleados.php"  class="button">Volver</a>
		</div>
    </body>
</html>
   