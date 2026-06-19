<?php
// Coordenadas exactas de Valladolid
$lat = 41.65518;
$lon = -4.72372;
// Parámetros para previsión horaria de 1 solo día
$params = [
    'latitude' => $lat,
    'longitude' => $lon,
    'hourly' => 'temperature_2m,precipitation_probability', // Puedes añadir más variables
    'forecast_days' => 1,
    'timezone' => 'Europe/Madrid'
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
			if ($response === false) {
				echo "Error al obtener datos de la API.";
	} else {
					$data = json_decode($response, true);
					if (isset($data['hourly'])) {
						echo "Previsión por horas para Valladolid:<br>";		
						// La API devuelve arrays paralelos: 'time' y 'temperature_2m'
						foreach ($data['hourly']['time'] as $index  => $timestamp) {
							$temp = $data['hourly']['temperature_2m'][$index];
							$prob = $data['hourly']['precipitation_probability'][$index];
							$fechaUnix = strtotime($timestamp);
        					  $fechaFormateada = date("d/m/Y", $fechaUnix); // Ejemplo: 14/01/2026
                                                                              $horaFormateada = date("H:i", $fechaUnix);  
	echo "Fecha y hora:" .$fechaFormateada  ."[".$horaFormateada ."] Temp:" .$temp ."C | Lluvia: " .$prob ."% <br>";
						}
					} else {
						echo "No se pudieron obtener los datos horarios.";
					}
			 }		
			?>
			</body>
		</html>
