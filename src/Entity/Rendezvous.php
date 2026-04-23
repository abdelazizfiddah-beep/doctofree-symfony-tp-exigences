<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\RendezvousRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['rendezvous:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['rendezvous:detail']]
        )
    ],
    denormalizationContext: ['groups' => ['rendezvous:write']]
)]
#[ApiFilter(SearchFilter::class, properties: [
    'statut' => 'exact',
    'motif' => 'ipartial',
])]
#[ORM\Entity(repositoryClass: RendezvousRepository::class)]
class Rendezvous
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups([
        'rendezvous:list',
        'rendezvous:detail',
        'patient:detail',
        'medecin:detail'
    ])]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups([
        'rendezvous:list',
        'rendezvous:detail',
        'patient:detail',
        'medecin:detail',
        'rendezvous:write'
    ])]
    private ?\DateTimeImmutable $dateHeure = null;

    #[ORM\Column]
    #[Groups([
        'rendezvous:list',
        'rendezvous:detail',
        'patient:detail',
        'medecin:detail',
        'rendezvous:write'
    ])]
    private ?int $dureeMinutes = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups([
        'rendezvous:list',
        'rendezvous:detail',
        'patient:detail',
        'medecin:detail',
        'rendezvous:write'
    ])]
    private ?string $motif = null;

    #[ORM\Column(length: 20)]
    #[Groups([
        'rendezvous:list',
        'rendezvous:detail',
        'patient:detail',
        'medecin:detail',
        'rendezvous:write'
    ])]
    private ?string $statut = 'planifié';

    #[ORM\ManyToOne(inversedBy: 'rendezVous')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups([
        'rendezvous:list',
        'rendezvous:detail'
    ])]
    private ?Medecin $medecin = null;

    #[ORM\ManyToOne(inversedBy: 'rendezVous')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups([
        'rendezvous:list',
        'rendezvous:detail'
    ])]
    private ?Patient $patient = null;

    #[ORM\OneToOne(mappedBy: 'rendezVous', cascade: ['persist', 'remove'])]
    #[Groups(['rendezvous:detail'])]
    private ?Consultation $consultation = null;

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

    public function getDureeMinutes(): ?int
    {
        return $this->dureeMinutes;
    }

    public function setDureeMinutes(int $dureeMinutes): static
    {
        $this->dureeMinutes = $dureeMinutes;
        return $this;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(?string $motif): static
    {
        $this->motif = $motif;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getMedecin(): ?Medecin
    {
        return $this->medecin;
    }

    public function setMedecin(?Medecin $medecin): static
    {
        $this->medecin = $medecin;
        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;
        return $this;
    }

    public function getConsultation(): ?Consultation
    {
        return $this->consultation;
    }

    public function setConsultation(?Consultation $consultation): static
    {
        if ($consultation === null && $this->consultation !== null) {
            $this->consultation->setRendezVous(null);
        }

        if ($consultation !== null && $consultation->getRendezVous() !== $this) {
            $consultation->setRendezVous($this);
        }

        $this->consultation = $consultation;
        return $this;
    }
}
