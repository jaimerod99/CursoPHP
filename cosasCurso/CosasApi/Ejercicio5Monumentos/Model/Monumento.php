<?php
include_once './Model/Coordenada.php';
include_once './Model/Poblacion.php';

class Monumento {
    private string $identificador;
    private string $nombre;
    private string $tipoMonumento;
    private array $identificadorBienInteresCultural;
    private string $calle;
    private string $yacimiento;
    private string $clasificacion;
    private array $tipoConstruccion;
    private string $codigoPostal;
    private string $descripcion;
    private array $periodoHistorico;
    private Poblacion $poblacion;
    private Coordenada $coordenadas;

    public function __construct(
        string $identificador, string $nombre, string $tipoMonumento, array $identificadorBienInteresCultural,
        string $calle, string $yacimiento, string $clasificacion, array $tipoConstruccion,
        string $codigoPostal, string $descripcion, array $periodoHistorico,
        Poblacion $poblacion, Coordenada $coordenadas
    ) {
        $this->identificador = $identificador;
        $this->nombre = $nombre;
        $this->tipoMonumento = $tipoMonumento;
        $this->identificadorBienInteresCultural = $identificadorBienInteresCultural;
        $this->calle = $calle;
        $this->yacimiento = $yacimiento;
        $this->clasificacion = $clasificacion;
        $this->tipoConstruccion = $tipoConstruccion;
        $this->codigoPostal = $codigoPostal;
        $this->descripcion = $descripcion;
        $this->periodoHistorico = $periodoHistorico;
        $this->poblacion = $poblacion;
        $this->coordenadas = $coordenadas;
    }

    // Getters 
    public function getNombre(): string { return $this->nombre; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getTipoMonumento(): string { return $this->tipoMonumento; }
    public function getPoblacion(): Poblacion { return $this->poblacion; }
    public function getPeriodoHistorico(): array { return $this->periodoHistorico; }
    public function getCalle(): string { return $this->calle; }
}