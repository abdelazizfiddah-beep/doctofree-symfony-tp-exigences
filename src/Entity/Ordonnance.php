<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\OrdonnanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['ordonnance:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['ordonnance:detail']]
        )
    ]
)]
#[ORM\Entity(repositoryClass: OrdonnanceRepository::class)]
class Ordonnance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['ordonnance:list', 'ordonnance:detail', 'consultation:detail'])]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups(['ordonnance:list', 'ordonnance:detail', 'consultation:detail'])]
    private ?\DateTimeImmutable $dateEmission = null;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups(['ordonnance:list', 'ordonnance:detail', 'consultation:detail'])]
    private ?\DateTimeImmutable $dateValidite = null;

    // Instructions seulement sur la vue détaillée de l'ordonnance
    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['ordonnance:detail'])]
    private ?string $instructions = null;

    #[ORM\OneToOne(inversedBy: 'ordonnance', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['ordonnance:detail'])]
    private ?Consultation $consultation = null;

    #[ORM\OneToMany(targetEntity: Prescription::class, mappedBy: 'ordonnance', cascade: ['persist', 'remove'])]
    #[Groups(['ordonnance:detail', 'consultation:detail'])]
    private Collection $prescriptions;

    public function __construct()
    {
        $this->prescriptions = new ArrayCollection();
        $this->dateEmission = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateEmission(): ?\DateTimeImmutable
    {
        return $this->dateEmission;
    }

    public function setDateEmission(\DateTimeImmutable $dateEmission): static
    {
        $this->dateEmission = $dateEmission;
        return $this;
    }

    public function getDateValidite(): ?\DateTimeImmutable
    {
        return $this->dateValidite;
    }

    public function setDateValidite(\DateTimeImmutable $dateValidite): static
    {
        $this->dateValidite = $dateValidite;
        return $this;
    }

    public function getInstructions(): ?string
    {
        return $this->instructions;
    }

    public function setInstructions(?string $instructions): static
    {
        $this->instructions = $instructions;
        return $this;
    }

    public function getConsultation(): ?Consultation
    {
        return $this->consultation;
    }

    public function setConsultation(Consultation $consultation): static
    {
        $this->consultation = $consultation;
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
