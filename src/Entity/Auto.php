<?php
declare(strict_types=1);
namespace BritosGab\ProyectoLibrerias\Entity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "auto")]
Class Auto {
        
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 10)]
    private $patente = '';

    #[ORM\Column(type: 'string', length: 50)]
    private $marca = '';

    #[ORM\Column(type: 'integer')]
    private $modelo = 0;

    #[ORM\ManyToOne(targetEntity: Persona::class, inversedBy: 'autos')]
    #[ORM\JoinColumn(name: 'dniDuenio', referencedColumnName: 'nroDni')]
    private ?Persona $duenio = null;

    // Constructor => por defecto

    // Getters
    public function getPatente (): string {
        return $this->patente;
    }

    public function getMarca (): string {
        return $this->marca;
    }

    public function getModelo (): int {
        return $this->modelo;
    }

    public function getDuenio (): Persona {
        return $this->duenio;
    }

    // Setters

    public function setPatente (string $patente): void {
        $this->patente = $patente;
    }

    public function setMarca (string $marca): void {
        $this->marca = $marca;
    }

    public function setModelo (int $modelo): void {
        $this->modelo = $modelo;
    }

    public function setDuenio (?Persona $duenio): void {
        $this->duenio = $duenio;
    }

    // A String
    public function __toString () {
        $cadena = "----------Auto----------<br>";
        $cadena .= "Patente: " . $this->getPatente () . "<br>";
        $cadena .= "Marca: " . $this->getMarca () . "<br>";
        $cadena .= "Modelo: " . $this->getModelo () . "<br>";
        $cadena .= "Número de documento del dueño: " . $this->getDuenio()->getNroDni() . "<br>";
        return $cadena;
    }
}