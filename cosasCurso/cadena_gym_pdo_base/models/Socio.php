<?php
class Socio {
    private ?int $IdSocio;
    private string $Nombre;
    private string $DNI;
    private string $Email;
    private string $PasswordHash;
    private float $CuotaMensual;
    private DateTime $FechaAlta;
    private int $idGimnasio;

    public function __construct(
        string $Nombre,
        string $DNI,
        string $Email,
        string $PasswordHash,
        float $CuotaMensual,
        string $FechaAlta,
        int $idGimnasio,
        ?int $IdSocio=null
    ) {
        $this->Nombre = $Nombre;
        $this->DNI = $DNI;
        $this->Email = $Email;
        $this->PasswordHash = $PasswordHash;
        $this->CuotaMensual = $CuotaMensual;
        $this->FechaAlta = new DateTime($FechaAlta);
        $this->idGimnasio = $idGimnasio;
        $this->IdSocio = $IdSocio;
    }

    public function getIdSocio(): ?int { return $this->IdSocio; }
    public function getNombre(): string { return $this->Nombre; }
    public function getDNI(): string { return $this->DNI; }
    public function getEmail(): string { return $this->Email; }
    public function getPasswordHash(): string { return $this->PasswordHash; }
    public function getCuotaMensual(): float { return $this->CuotaMensual; }
    public function getFechaAlta(): DateTime { return $this->FechaAlta; }
    public function getIdGimnasio(): int { return $this->idGimnasio; }
}
