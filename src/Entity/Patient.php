<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\PatientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['patient:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['patient:detail']]
        )
    ],
    denormalizationContext: ['groups' => ['patient:write']]
)]
#[ApiFilter(SearchFilter::class, properties: [
    'nom' => 'ipartial',
    'prenom' => 'ipartial',
])]
#[ORM\Entity(repositoryClass: PatientRepository::class)]
class Patient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups([
        'patient:list',
        'patient:detail',
        'rendezvous:list',
        'rendezvous:detail',
        'consultation:list',
        'consultation:detail'
    ])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Groups([
        'patient:list',
        'patient:detail',
        'rendezvous:list',
        'rendezvous:detail',
        'consultation:list',
        'consultation:detail'
    ])]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    #[Groups([
        'patient:list',
        'patient:detail',
        'rendezvous:list',
        'rendezvous:detail',
        'consultation:list',
        'consultation:detail'
    ])]
    private ?string $prenom = null;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups([
        'patient:list',
        'patient:detail'
    ])]
    private ?\DateTimeImmutable $dateNaissance = null;

    #[ORM\Column(length: 20)]
    #[Groups([
        'patient:list',
        'patient:detail',
        'patient:write'
    ])]
    private ?string $telephone = null;

    #[ORM\Column(length: 180)]
    #[Groups([
        'patient:detail',
        'patient:write'
    ])]
    private ?string $email = null;

    #[ORM\Column(length: 50)]
    #[Groups([
        'patient:detail',
        'patient:write'
    ])]
    private ?string $numeroSecu = null;

    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups([
        'patient:detail'
    ])]
    private ?\DateTimeImmutable $dateInscription = null;

    #[ORM\OneToMany(targetEntity: Rendezvous::class, mappedBy: 'patient')]
    #[Groups([
        'patient:detail'
    ])]
    private Collection $rendezVous;

    public function __construct()
    {
        $this->rendezVous = new ArrayCollection();
        $this->dateInscription = new \DateTimeImmutable();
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getDateNaissance(): ?\DateTimeImmutable
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(\DateTimeImmutable $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getNumeroSecu(): ?string
    {
        return $this->numeroSecu;
    }

    public function setNumeroSecu(string $numeroSecu): static
    {
        $this->numeroSecu = $numeroSecu;
        return $this;
    }

    public function getDateInscription(): ?\DateTimeImmutable
    {
        return $this->dateInscription;
    }

    public function setDateInscription(\DateTimeImmutable $dateInscription): static
    {
        $this->dateInscription = $dateInscription;
        return $this;
    }

    /**
     * @return Collection<int, Rendezvous>
     */
    public function getRendezVous(): Collection
    {
        return $this->rendezVous;
    }

    public function addRendezVous(Rendezvous $rendezVous): static
    {
        if (!$this->rendezVous->contains($rendezVous)) {
            $this->rendezVous->add($rendezVous);
            $rendezVous->setPatient($this);
        }
        return $this;
    }

    public function removeRendezVous(Rendezvous $rendezVous): static
    {
        if ($this->rendezVous->removeElement($rendezVous)) {
            if ($rendezVous->getPatient() === $this) {
                $rendezVous->setPatient(null);
            }
        }
        return $this;
    }
}
