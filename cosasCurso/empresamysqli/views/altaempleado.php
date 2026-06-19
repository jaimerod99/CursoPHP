<!DOCTYPE html>
		<html>
			<head>
				<title>ALTA EMPLEADO</title>
				<link href="../css/formulario.css" rel="stylesheet">
			</head>
			<body>
			<div class="testbox">
				<h3>Alta de Empleado</h3>
				<form action="altaempleadoresul.php" method="POST">
					<br>
				    <label for="dni">Dni:</label>
					<br>
						<input type="text" name="dni" placeholder="Escriba su dni" required>
					<br>
					<label for="nombre">Nombre:</label>
					<br>
						<input type="text" name="nombre" placeholder="Escriba su nombre" required>
					<br>
					<label for="apellidos">Apellidos:</label>
					<br>
						<input type="text" name="apellidos" placeholder="Escriba sus apellidos" required>
					<br>
					<label for="edad">Edad:</label>
					<br>
						<input type="text" name="edad" placeholder="Escriba su edad" required>
					<br>
					<label for="iddepartamento">Departamento:</label>
					<br>
					<select name="iddepartamento">
						<?php
						//leer todos los departamentos
						include '../dao/DepartamentoDAO.php';
						$dpoDAO=new DepartamentoDAO();
						$result = $dpoDAO->leerTodos();
						foreach($result as $item): ?>
							<option value="<?php echo $item['id'] ?>"><?php echo $item['nombre'] ?></option> 
						<?php endforeach; ?>    
					</select>	
					<br>
					<br>
					<input type="submit" value="Crear">
					<br>
					<br>
					<a href="principalempleados.php"  class="button">Volver</a>
				</form>
			</div>	
			</body>
			</html>
	
