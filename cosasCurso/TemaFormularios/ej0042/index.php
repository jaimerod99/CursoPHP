<!DOCTYPE html>
<html>
<head>
    <title>Formulario con campos ocultos sin variables de sesión</title>
    <meta charset="UTF-8">
</head>
<body>
<?php
if (empty($_POST)) {
   //INCIALIZAR EL JUEGO
   $intentos=0;
   $numeroAcertar=rand(1,10);
}
else {
	//JUEGO EL HA COMENADO
    //1-recupero los valores de controles los ocultos
	$intentos		=$_POST['intentos'];
    $numeroAcertar	=$_POST['numeroAcertar'];
	//2-comparar los numeros a ver si acierto
	$numero=$_POST['numero'];
	if ($numero==$numeroAcertar) echo "Felicidades acertaste es el $numero";
	else {
		$intentos++;
		if ($numero>$numeroAcertar) echo "El indicado $numero es mayor y vas $intentos intentos";
		else 						echo "El indicado $numero es menor y vas $intentos intentos";
	}
	
}
?>
	<section style="display: block; width: 90%; min width: 350px; margin: 0 auto;">
    <form action="index.php" method="POST">
		<div>
			<label for="numero">Introduce un número:  </label>
			<input type="number" name="numero" id="numero" min="1" max="10">
			<br>
			<input type="number" name="intentos" id="intentos" value="<?php echo $intentos;?>" hidden>
			<br>
			<input type="number" name="numeroAcertar" id="numeroAcertar" value="<?php echo $numeroAcertar;?>" hidden>
		</div>
		<br>
		<div>
			<input type="submit" value="Enviar">
			<input type="reset"  value="Reestablecer">
		</div>
		
    </form>
</body>
</html>