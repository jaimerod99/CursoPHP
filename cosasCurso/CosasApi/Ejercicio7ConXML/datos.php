<?php
class Day {
       private string $date;
    private string $temperature_max;
    private string $temperature_min;
    private string $icon;
    private string $text;
    private string $humidity;
    private string $wind;
    private string $wind_direction;
    private string $icon_wind;
    private string $sunrise;
    private string $sunset;
    private string $moonrise;
    private string $moonset;
    private string $moon_phases_icon;
    public function __construct() {
    }
    public function getDate(): string {
        return $this->date;
    }
 
    public function getTemperature_max(): string {
        return $this->temperature_max;
    }
 
    public function getTemperature_min(): string {
        return $this->temperature_min;
    }
 
    public function getIcon(): string {
        return $this->icon;
    }
 
    public function getText(): string {
        return $this->text;
    }
 
    public function getHumidity(): string {
        return $this->humidity;
    }
 
    public function getWind(): string {
        return $this->wind;
    }
 
    public function getWind_direction(): string {
        return $this->wind_direction;
    }
 
    public function getIcon_wind(): string {
        return $this->icon_wind;
    }
 
    public function getSunrise(): string {
        return $this->sunrise;
    }
 
    public function getSunset(): string {
        return $this->sunset;
    }
 
    public function getMoonrise(): string {
        return $this->moonrise;
    }
 
    public function getMoonset(): string {
        return $this->moonset;
    }
 
    public function getMoon_phases_icon(): string {
        return $this->moon_phases_icon;
    }
 
    public function setDate(string $date): void {
        $this->date = $date;
    }
 
    public function setTemperature_max(string $temperature_max): void {
        $this->temperature_max = $temperature_max;
    }
 
    public function setTemperature_min(string $temperature_min): void {
        $this->temperature_min = $temperature_min;
    }
 
    public function setIcon(string $icon): void {
        $this->icon = $icon;
    }
 
    public function setText(string $text): void {
        $this->text = $text;
    }
 
    public function setHumidity(string $humidity): void {
        $this->humidity = $humidity;
    }
 
    public function setWind(string $wind): void {
        $this->wind = $wind;
    }
 
    public function setWind_direction(string $wind_direction): void {
        $this->wind_direction = $wind_direction;
    }
 
    public function setIcon_wind(string $icon_wind): void {
        $this->icon_wind = $icon_wind;
    }
 
    public function setSunrise(string $sunrise): void {
        $this->sunrise = $sunrise;
    }
 
    public function setSunset(string $sunset): void {
        $this->sunset = $sunset;
    }
 
    public function setMoonrise(string $moonrise): void {
        $this->moonrise = $moonrise;
    }
 
    public function setMoonset(string $moonset): void {
        $this->moonset = $moonset;
    }
 
    public function setMoon_phases_icon(string $moon_phases_icon): void {
        $this->moon_phases_icon = $moon_phases_icon;
    }
 
}
// Establece la cabecera para mostrar correctamente los caracteres especiales (acentos, etc.)
header('Content-Type: text/html; charset=utf-8');

$url = "https://api.tutiempo.net/xml/?lan=es&apid=zwDX4azaz4X4Xqs&lid=3768";

// El contexto que usas es para saltarse la verificación del certificado SSL.
// Es útil para entornos de desarrollo, pero no se recomienda en producción.
$context = stream_context_create([
    "ssl" => [
        "verify_peer"      => false,
        "verify_peer_name" => false
    ]
]);

// 1. OBTENER EL CONTENIDO
$xmlContent = file_get_contents($url, false, $context);

// 2. VERIFICAR SI LA PETICIÓN FALLÓ
if ($xmlContent === false) {
    die("Error Crítico: file_get_contents() no pudo obtener los datos de la URL");
}

// libxml_use_internal_errors(true) captura los errores de parseo sin mostrarlos en pantalla.
libxml_use_internal_errors(true);
// 3.PROCESAR EL XML
$xml = simplexml_load_string($xmlContent);

// 4. VERIFICAR SI EL XML ES VÁLIDO
if ($xml === false) {
    echo "Error: No se pudo procesar el XML. La API puede haber devuelto un error o el formato no es válido.<br>";
    die();
}

//MOSTRAR EL CONTENIDO RECUPERADO
echo "<pre>";
var_dump($xml);
echo "</pre>";

// RECUPERAMOS LOS DATOS
//copyright
if (isset($xml->copyright)) {
    $copyright = (string)$xml->copyright;
    echo "<h3> copyright:".$copyright."<h3>";
}
//use
if (isset($xml->use)) {
    $use = (string)$xml->use;
    echo "<h3> use: ".$use."</h3>";
}
//information
if (isset($xml->information)) {
    //["information"]=>["temperature"]
    //["information"]=>["wind"]
    //["information"]=>["humidity"]
    //["information"]=>["pressure"]
    $temperature =      (string)$xml->information->temperature;
    $wind=              (string)$xml->information->wind;
    $humidity =         (string)$xml->information->humidity;
    $presure =          (string)$xml->information->pressure;

    echo "<h3>Information: {$temperature}-{$wind}-{$humidity}-{$presure}</h3>";
}


//web
if (isset($xml->web)) {
    $web = (string)$xml->web;
    echo "<h3> web:".$web ."<h3>";
} 
//language  
if (isset($xml->language)) {
    $language = (string)$xml->language;
    echo "<h3> Language:".$language ."<h3>";
}
//dia1
if(isset($xml->day1)){
    // echo "existe";
    echo "<h3>Dia 1</h3>";

    $day1=(string)$xml->day1;
    $date=(string)$xml->day1->date;
    $temperatureMax=(string)$xml->day1->temperature_max;
    $temperatureMin=(string)$xml->day1->temperature_min;
    echo "<h3>Fecha ".$date."</h3>";
    echo "<h3>Temperatura max ".$temperatureMax."</h3>";
    echo "<h3>Temperatura min ".$temperatureMin."</h3>";

}
//hora1
if(isset($xml->hour_hour)){
    echo "<h3>Hora 1</h3>";
    $hour1=(string)$xml->hour1;
    $date=(string)$xml->hour_hour->hour1->date;
    $hour=(string)$xml->hour_hour->hour1->hour_data;
    $temperature=(string)$xml->hour_hour->hour1->temperature;
    echo "<h3>Fecha ".$date."</h3>";
    echo "<h3>Hora ".$hour."</h3>";
    echo "<h3>Temperatura ".$temperature."</h3>";


}
//locality
if (isset($xml->locality)) {        
     //["locality"]=>["name"]
     //["locality"]=>["url_weather_forecast_15_days"]
     //["locality"]=>["url_hourly_forecast"]
     //["locality"]=>["country"]
     //["locality"]=>["url_country"] 
    $nombre = (string)$xml->locality->name;  
    $url_weather = (string)$xml->locality->url_weather_forecast_15_days; 
    $url_hourly = (string)$xml->locality->url_hourly_forecast; 
    $country = (string)$xml->locality->country; 
    $url_country = (string)$xml->locality->url_country;  

    echo "<h3>Locality: {$nombre}-{$url_weather}-{$url_hourly}-{$country}-{$url_country}</h3>";
    } 
//dias
// 7 dias
foreach ($xml->children() as $nodeName => $node) {
    // Solo procesar los nodos que empiecen con "day"
    if (str_starts_with($nodeName, 'day')) {
        $dia = new Day();
        $dia->setDate((string)$node->date);
        $dia->setTemperature_max((string)$node->temperature_max);
        $dia->setTemperature_min((string)$node->temperature_min);
        $dia->setIcon((string)$node->icon);
        $dia->setText((string)$node->text);
        $dia->setHumidity((string)$node->humidity);
        $dia->setWind((string)$node->wind);
        $dia->setWind_direction((string)$node->wind_direction);
        $dia->setIcon_wind((string)$node->icon_wind);
        $dia->setSunrise((string)$node->sunrise);
        $dia->setSunset((string)$node->sunset);
        $dia->setMoonrise((string)$node->moonrise);
        $dia->setMoonset((string)$node->moonset);
        $dia->setMoon_phases_icon((string)$node->moon_phases_icon);

        var_dump($dia);
        echo "<br><br>";
        $daysArray[] = $dia;
    }
}
echo "SEGUIR LEYENDO, HAY QUE CARGAR OBJETOS CON LO LEIDO";

?>