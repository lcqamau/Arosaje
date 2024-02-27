<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use App\Repository\PlantesRepository;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PlantesRepository::class)]
#[ApiResource(normalizationContext:["groups"=>"plante_read"])]
class Plante
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups("plante_read")]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups("plante_read")]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    #[Groups("plante_read")]
    private ?string $pbsante = null;

    #[ORM\Column]
    #[Groups("plante_read")]
    private ?int $nombre = null;

    #[ORM\Column(length: 255)]
    #[Groups("plante_read")]
    private ?string $entretiens = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPbsante(): ?string
    {
        return $this->pbsante;
    }

    public function setPbsante(string $pbsante): static
    {
        $this->pbsante = $pbsante;

        return $this;
    }

    public function getNombre(): ?int
    {
        return $this->nombre;
    }

    public function setNombre(int $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getEntretiens(): ?string
    {
        return $this->entretiens;
    }

    public function setEntretiens(string $entretiens): static
    {
        $this->entretiens = $entretiens;

        return $this;
    }
}
