<?php
class Clase {
    private ?int $idClase;
    private string $Nombre;
    private int $DiaDelMes;
    private string $HoraInicio;
    private string $HoraFin;
    private int $CupoMax;
    private int $idGimnasio;

    public function __construct(
        string $Nombre, int $DiaDelMes, string $HoraInicio, string $HoraFin,
        int $CupoMax, int $idGimnasio, ?int $idClase=null
    ) {
        $this->Nombre = $Nombre;
        $this->DiaDelMes = $DiaDelMes;
        $this->HoraInicio = $HoraInicio;
        $this->HoraFin = $HoraFin;
        $this->CupoMax = $CupoMax;
        $this->idGimnasio = $idGimnasio;
        $this->idClase = $idClase;
    }

    public function getIdClase(): ?int { return $this->idClase; }
    public function getNombre(): string { return $this->Nombre; }
    public function getDiaDelMes(): int { return $this->DiaDelMes; }
    public function getHoraInicio(): string { return $this->HoraInicio; }
    public function getHoraFin(): string { return $this->HoraFin; }
    public function getCupoMax(): int { return $this->CupoMax; }
    public function getIdGimnasio(): int { return $this->idGimnasio; }
}
