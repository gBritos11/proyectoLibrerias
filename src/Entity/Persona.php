<?php
declare(strict_types=1);
namespace BritosGab\ProyectoLibrerias\Entity;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use DateTimeImmutable;

#[ORM\Entity]
#[ORM\Table(name: "persona")]
class Persona {

    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 10)]
    private string $nroDni;

    #[ORM\Column(type: 'string', length: 50)]
    private string $apellido = '';

    #[ORM\Column(type: 'string', length: 50)]
    private string $nombre = '';

    #[ORM\Column(type: 'date_immutable')]
    private DateTimeImmutable $fechaNac;

    #[ORM\Column(type: 'string', length: 20)]
    private string $telefono = '';

    #[ORM\Column(type: 'string', length: 200)]
    private string $domicilio = '';

    #[ORM\OneToMany(targetEntity: Auto::class, mappedBy: 'duenio')]
    private Collection $autos;

    // Constructor
    public function __construct() {
        // Inicializa la fecha de nacimiento a una instancia válida,
        // ya que DateTimeImmutable no puede ser nula.
        $this->fechaNac = new DateTimeImmutable();
        $this->autos = new ArrayCollection();
    }
    
    // Getters
    public function getNroDni (): string {
        return $this->nroDni;
    }

    public function getApellido (): string {
        return $this->apellido;
    }
    
    public function getNombre (): string {
        return $this->nombre;
    }
    
    public function getFechaNac (): DateTimeImmutable {
        return $this->fechaNac;
    }
    
    public function getTelefono (): string {
        return $this->telefono;
    }
    
    public function getDomicilio (): string {
        return $this->domicilio;
    }

    public function getAutos (): Collection {
        return $this->autos;
    }
    
    // Setters
    public function setNroDni (string $nroDoc): void {
        $this->nroDni = $nroDoc;
    }

    public function setApellido (string $apellido): void {
        $this->apellido = $apellido;
    }

    public function setNombre (string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setFechaNac (DateTimeImmutable $fechaNac): void {
        $this->fechaNac = $fechaNac;
    }

    public function setTelefono (string $telefono): void {
        $this->telefono = $telefono;
    }

    public function setDomicilio (string $domicilio): void {
        $this->domicilio = $domicilio;
    }

    public function agregarAuto(Auto $auto): void {
        $colAutos = $this->getAutos();
        // Si el auto no está ya en la colección de esta persona...
        if (!$colAutos->contains($auto)) {
            // ...lo añadimos.
            $colAutos[] = $auto;
            // Actualizamos el dueño en el objeto Auto
            // para mantener la consistencia en ambos lados de la relación.
            $auto->setDuenio($this);
        }
    }

    public function removerAuto(Auto $auto): void {
        $colAutos = $this->getAutos();
        // Si la colección contiene el auto, lo eliminamos.
        if ($colAutos->removeElement($auto)) {
            // Y de nuevo, actualizamos el otro lado de la relación.
            // Si el dueño del auto era esta persona, lo ponemos a null.
            if ($auto->getDuenio() === $this) {
                $auto->setDuenio(null);
            }
        }
    }
    
    // __toString
    public function __toString () {
        $cadena = "----------Persona----------<br>";
        $cadena .= "Número de documento: " . $this->getNroDni () . "<br>";
        $cadena .= "Apellido: " . $this->getApellido () . "<br>";
        $cadena .= "Nombre: " . $this->getNombre () . "<br>";
        $cadena .= "Fecha de nacimiento: " . $this->getFechaNac ()->format('d/m/Y') . "<br>";
        $cadena .= "Número de teléfono: " . $this->getTelefono () . "<br>";
        $cadena .= "Domicilio: " . $this->getDomicilio () . "<br>";

        return $cadena;
    }
}