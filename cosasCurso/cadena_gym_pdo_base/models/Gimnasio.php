<?php
class Gimnasio {
    private ?int $idGimnasio;
    private string $Nombre;
    private string $Poblacion;

    public function __construct(string $Nombre, string $Poblacion, ?int $idGimnasio=null) {
        $this->Nombre = $Nombre;
        $this->Poblacion = $Poblacion;
        $this->idGimnasio = $idGimnasio;
    }
    public function getIdGimnasio(): ?int { return $this->idGimnasio; }
    public function getNombre(): string { return $this->Nombre; }
    public function getPoblacion(): string { return $this->Poblacion; }
}
