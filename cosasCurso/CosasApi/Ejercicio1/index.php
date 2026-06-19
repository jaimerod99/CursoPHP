<?php
$params = [
   // Coordenadas exactas de Valladolid
    'latitude' => 41.65518,
    'longitude' => -4.72372,
    'current_weather' => 'true',
    //timezone=Europe/Madrid: Asegura que las horas coincidan con el horario local 
    'timezone' => 'Europe/Madrid',
    //hourly=temperature_2m: Solicita la temperatura a 2 metros de altura..
    'hourly' => 'temperature_2m' 
];
$url = "https://api.open-meteo.com/v1/forecast?" . http_build_query($params);
$response = file_get_contents($url);
?>
<!DOCTYPE html>
		<html>
			<head>
				<title>ACCESO API</title>
			</head>
			<body>
			<?php
			// Procesar la respuesta
			if ($response === false) {
				echo "Error al obtener datos de la API.";
			} else {
				// Convierte JSON a array asociativo
				$data = json_decode($response, true); 
				// Verificar si la decodificación fue exitosa y si hay datos
				if (json_last_error() === JSON_ERROR_NONE && !empty($data)) {
					echo "Datos Meteorológicos para: Valladolid<br>";		
					echo "Temperatura: " . $data['current_weather']['temperature'] . "°C <br>";
    				               echo "Hora local: " . $data['current_weather']['time'];
	} else {
					echo "Error al decodificar JSON o datos vacíos.";
				}
			}	
			?>
			</body>
		</html>
