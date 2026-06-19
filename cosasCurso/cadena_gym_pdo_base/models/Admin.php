<?php
class Admin {
    private ?int $idAdmin;
    private string $Nombre;
    private string $Email;
    private string $PasswordHash;

    public function __construct(string $Nombre, string $Email, string $PasswordHash, ?int $idAdmin=null) {
        $this->Nombre = $Nombre;
        $this->Email = $Email;
        $this->PasswordHash = $PasswordHash;
        $this->idAdmin = $idAdmin;
    }

    public function getIdAdmin(): ?int { return $this->idAdmin; }
    public function getNombre(): string { return $this->Nombre; }
    public function getEmail(): string { return $this->Email; }
    public function getPasswordHash(): string { return $this->PasswordHash; }
}
