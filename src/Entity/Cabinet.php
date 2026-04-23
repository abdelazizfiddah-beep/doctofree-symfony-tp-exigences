<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\CabinetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['cabinet:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['cabinet:detail']]
        )
    ],
    denormalizationContext: ['groups' => ['cabinet:write']]
)]
#[ORM\Entity(repositoryClass: CabinetRepository::class)]
class Cabinet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['cabinet:list', 'cabinet:detail'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['cabinet:list', 'cabinet:detail'])]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    #[Groups(['cabinet:list', 'cabinet:detail'])]
    private ?string $adresse = null;

    #[ORM\Column(length: 20)]
    #[Groups(['cabinet:detail'])]
    private ?string $telephone = null;

    #[ORM\ManyToMany(targetEntity: Medecin::class, inversedBy: 'cabinets')]
    #[Groups(['cabinet:detail'])]
    private Collection $medecins;

    public function __construct()
    {
        $this->medecins = new ArrayCollection();
    }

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

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;
        return $this;
    }

    /**
     * @return Collection<int, Medecin>
     */
    public function getMedecins(): Collection
    {
        return $this->medecins;
    }

    public function addMedecin(Medecin $medecin): static
    {
        if (!$this->medecins->contains($medecin)) {
            $this->medecins->add($medecin);
        }
        return $this;
    }

    public function removeMedecin(Medecin $medecin): static
    {
        $this->medecins->removeElement($medecin);
        return $this;
    }
}
