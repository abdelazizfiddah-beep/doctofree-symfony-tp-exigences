<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\PrescriptionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['prescription:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['prescription:detail']]
        )
    ]
)]
#[ORM\Entity(repositoryClass: PrescriptionRepository::class)]
class Prescription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups([
        'prescription:list',
        'prescription:detail',
        'ordonnance:detail',
        'consultation:detail'
    ])]
    private ?int $id = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['prescription:list', 'prescription:detail', 'ordonnance:detail', 'consultation:detail'])]
    private ?string $posologie = null;

    #[ORM\Column]
    #[Groups(['prescription:list', 'prescription:detail', 'ordonnance:detail', 'consultation:detail'])]
    private ?int $dureeJours = null;

    #[ORM\Column(length: 100)]
    #[Groups(['prescription:list', 'prescription:detail', 'ordonnance:detail', 'consultation:detail'])]
    private ?string $frequence = null;

    #[ORM\ManyToOne(inversedBy: 'prescriptions')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['prescription:detail', 'ordonnance:detail', 'consultation:detail'])]
    private ?Medicament $medicament = null;

    #[ORM\ManyToOne(inversedBy: 'prescriptions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ordonnance $ordonnance = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPosologie(): ?string
    {
        return $this->posologie;
    }

    public function setPosologie(string $posologie): static
    {
        $this->posologie = $posologie;
        return $this;
    }

    public function getDureeJours(): ?int
    {
        return $this->dureeJours;
    }

    public function setDureeJours(int $dureeJours): static
    {
        $this->dureeJours = $dureeJours;
        return $this;
    }

    public function getFrequence(): ?string
    {
        return $this->frequence;
    }

    public function setFrequence(string $frequence): static
    {
        $this->frequence = $frequence;
        return $this;
    }

    public function getMedicament(): ?Medicament
    {
        return $this->medicament;
    }

    public function setMedicament(?Medicament $medicament): static
    {
        $this->medicament = $medicament;
        return $this;
    }

    public function getOrdonnance(): ?Ordonnance
    {
        return $this->ordonnance;
    }

    public function setOrdonnance(?Ordonnance $ordonnance): static
    {
        $this->ordonnance = $ordonnance;
        return $this;
    }
}
