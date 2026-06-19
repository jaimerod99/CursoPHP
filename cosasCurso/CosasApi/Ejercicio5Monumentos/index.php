<?php
include_once './Model/Monumento.php';
$url = "https://opendata.jcyl.es/ficheros/cct/wtur/monumentos.json";

$arrContextOptions = [
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false,
    ],
];
$response = file_get_contents($url, false, stream_context_create($arrContextOptions));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mapa y Lista de Monumentos</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        /* 2. Estilo del contenedor del mapa */
        #mapa-interactivo { 
            height: 500px; 
            width: 100%; 
            border: 2px solid #2c3e50; 
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .monumento { border: 1px solid #ccc; margin: 10px 0; padding: 15px; background: #f9f9f9; border-radius: 5px; }
        .etiqueta { font-weight: bold; color: #2c3e50; }
    </style>
</head>
<body>

    <h2>Mapa de Localización</h2>
    <div id="mapa-interactivo"></div> 

    <h2>Listado Detallado de Monumentos</h2>
    <div id="lista-monumentos">
    <?php 
    if ($response === false) {
        echo "Error al obtener datos de la API.";
    } else {
        $data = json_decode($response, true);
        // $puntosMapa = []; // Array auxiliar para pasar datos al mapa

        if (isset($data['monumentos'])) {
            foreach ($data['monumentos'] as $m) {
                // Instanciar objetos como ya tenías
                $poblacion = new Poblacion(
                    $m['poblacion']['provincia'] ?? '',
                    $m['poblacion']['municipio'] ?? '',
                    $m['poblacion']['localidad'] ?? ''
                );

                $coordenadas = new Coordenada(
                    $m['coordenadas']['latitud'] ?? '0',
                    $m['coordenadas']['longitud'] ?? '0'
                );

                $objMonumento = new Monumento(
                    $m['identificador'] ?? '',
                    $m['nombre'] ?? '',
                    $m['tipoMonumento'] ?? '',
                    $m['identificadorBienInteresCultural'] ?? [],
                    $m['calle'] ?? '',
                    $m['yacimiento'] ?? '',
                    $m['clasificacion'] ?? '',
                    $m['tipoConstruccion'] ?? [],
                    $m['codigoPostal'] ?? '',
                    $m['Descripcion'] ?? '',
                    $m['periodoHistorico'] ?? [],
                    $poblacion,
                    $coordenadas
                );

                // Guardamos datos básicos para el JS del mapa
                if($coordenadas->getLatitud() != '0') {
                    $puntosMapa[] = [
                        'lat' => $coordenadas->getLatitud(),
                        'lng' => $coordenadas->getLongitud(),
                        'nombre' => $objMonumento->getNombre()
                    ];
                }

                // Mostrar datos en texto (Debajo del mapa)
                echo "<div class='monumento'>";
                echo "<h3>" . $objMonumento->getNombre() . "</h3>";
                echo "<p><span class='etiqueta'>Ubicación:</span> " . $objMonumento->getPoblacion()->getLocalidad() . " (" . $objMonumento->getPoblacion()->getProvincia() . ")</p>";
                echo "<div class='descripcion'>" . $objMonumento->getDescripcion() . "</div>";
                echo "</div>";
            }
        }
    }
    ?>
    </div>

     <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inicializar el mapa centrado en Castilla y León
        var map = L.map('mapa-interactivo').setView([41.65, -4.72], 7);

        // Añadir capa de OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Convertir el array de PHP a JSON para usarlo en JavaScript
        var monumentosParaMapa = <?php echo json_encode($puntosMapa); ?>;

        // Recorrer los monumentos y crear marcadores
        monumentosParaMapa.forEach(function(punto) {
            L.marker([punto.lat, punto.lng])
                .addTo(map)
                .bindPopup("<b>" + punto.nombre + "</b>");
        });
    </script> 

</body>
</html>