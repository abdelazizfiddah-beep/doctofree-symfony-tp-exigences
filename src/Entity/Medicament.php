<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\MedicamentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['medicament:admin:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['medicament:admin:detail']]
        )
    ]
)]
#[ORM\Entity(repositoryClass: MedicamentRepository::class)]
class Medicament
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups([
        'medicament:admin:list',
        'medicament:admin:detail',
        'prescription:detail'
    ])]
    private ?int $id = null;

    // Dans prescription + vue admin
    #[ORM\Column(length: 255)]
    #[Groups([
        'medicament:admin:list',
        'medicament:admin:detail',
        'prescription:detail'
    ])]
    private ?string $nom = null;

    // Dans prescription + vue admin
    #[ORM\Column(length: 100)]
    #[Groups([
        'medicament:admin:detail',
        'prescription:detail'
    ])]
    private ?string $dosage = null;

    // Vue admin seulement
    #[ORM\Column(length: 255)]
    #[Groups(['medicament:admin:detail'])]
    private ?string $dci = null;

    #[ORM\Column(length: 100)]
    #[Groups(['medicament:admin:detail'])]
    private ?string $forme = null;

    #[ORM\OneToMany(targetEntity: Prescription::class, mappedBy: 'medicament')]
    private Collection $prescriptions;

    public function __construct()
    {
        $this->prescriptions = new ArrayCollection();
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

    public function getDosage(): ?string
    {
        return $this->dosage;
    }

    public function setDosage(string $dosage): static
    {
        $this->dosage = $dosage;
        return $this;
    }

    public function getDci(): ?string
    {
        return $this->dci;
    }

    public function setDci(string $dci): static
    {
        $this->dci = $dci;
        return $this;
    }

    public function getForme(): ?string
    {
        return $this->forme;
    }

    public function setForme(string $forme): static
    {
        $this->forme = $forme;
        return $this;
    }

    /**
     * @return Collection<int, Prescription>
     */
    public function getPrescriptions(): Collection
    {
        return $this->prescriptions;
    }
}
