<?php
include './Model/Chiste.php';
$url = "https://api.chucknorris.io/jokes/random" ;
$response = file_get_contents($url);
?>
<!DOCTYPE html>
		<html>
			<head>
				<title>ACCESO API</title>
			</head>
			<body>
            <h2>Chiste Chuck Norris</h2>

			<?php
			if ($response === false) {
				echo "Error al obtener datos de la API.";
	} else {
					$data = json_decode($response, true);
					if (isset($data)) {
                        
                        // echo print_r($data);
                        echo "<br>";
                        // Creamos el objeto
                    $joke = ChuckNorrisJoke::fromArray($data);

                    // Accedemos a los datos
                        echo $joke->value;
                         echo "<img src='".$joke->iconUrl."' />";
                        echo "<p>".$joke->createdAt."</p>";
	// 					
					} else {
						echo "No se pudieron obtener los datos horarios.";
					}
			 }		
			?>
            <!-- <img src="https://api.chucknorris.io/img/avatar/chuck-norris.png" alt=""> -->
			</body>
		</html>
