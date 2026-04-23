<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\ConsultationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['consultation:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['consultation:detail']]
        )
    ],
    denormalizationContext: ['groups' => ['consultation:write']]
)]
#[ORM\Entity(repositoryClass: ConsultationRepository::class)]
class Consultation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups([
        'consultation:list',
        'consultation:detail',
        'rendezvous:detail',
        'patient:detail'
    ])]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups([
        'consultation:list',
        'consultation:detail',
        'rendezvous:detail',
        'patient:detail'
    ])]
    private ?\DateTimeImmutable $dateHeure = null;

    #[ORM\Column(length: 255)]
    #[Groups([
        'consultation:list',
        'consultation:detail',
        'rendezvous:detail',
        'patient:detail'
    ])]
    private ?string $diagnostic = null;

    // Seulement sur le détail, jamais en liste
    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['consultation:detail'])]
    private ?string $anamnese = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['consultation:detail'])]
    private ?string $notes = null;

    #[ORM\OneToOne(inversedBy: 'consultation', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups([
        'consultation:list',
        'consultation:detail'
    ])]
    private ?Rendezvous $rendezVous = null;

    #[ORM\OneToOne(mappedBy: 'consultation', cascade: ['persist', 'remove'])]
    #[Groups(['consultation:detail'])]
    private ?Ordonnance $ordonnance = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateHeure(): ?\DateTimeImmutable
    {
        return $this->dateHeure;
    }

    public function setDateHeure(\DateTimeImmutable $dateHeure): static
    {
        $this->dateHeure = $dateHeure;
        return $this;
    }

    public function getDiagnostic(): ?string
    {
        return $this->diagnostic;
    }

    public function setDiagnostic(string $diagnostic): static
    {
        $this->diagnostic = $diagnostic;
        return $this;
    }

    public function getAnamnese(): ?string
    {
        return $this->anamnese;
    }

    public function setAnamnese(?string $anamnese): static
    {
        $this->anamnese = $anamnese;
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;
        return $this;
    }

    public function getRendezVous(): ?Rendezvous
    {
        return $this->rendezVous;
    }

    public function setRendezVous(Rendezvous $rendezVous): static
    {
        $this->rendezVous = $rendezVous;
        return $this;
    }

    public function getOrdonnance(): ?Ordonnance
    {
        return $this->ordonnance;
    }

    public function setOrdonnance(?Ordonnance $ordonnance): static
    {
        if ($ordonnance === null && $this->ordonnance !== null) {
            $this->ordonnance->setConsultation(null);
        }

        if ($ordonnance !== null && $ordonnance->getConsultation() !== $this) {
            $ordonnance->setConsultation($this);
        }

        $this->ordonnance = $ordonnance;
        return $this;
    }
}
