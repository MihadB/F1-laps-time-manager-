<?php

namespace App\Entity;

use App\Repository\PilotRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PilotRepository::class)]
class Pilot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom du pilote est obligatoire.")]
    #[Assert\Length(min: 2, max: 50)]
    private ?string $name = null;


    #[ORM\Column(length: 255)]
    private ?string $team = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le numéro est obligatoire.")]
    #[Assert\Regex(pattern: "/^\d+$/", message: "Le numéro de pilote doit être composé uniquement de chiffres.")]
    private ?string $driver_number = null;


    #[ORM\Column(length: 255)]
    #[Assert\Country(message: "Veuillez entrer un code pays ou un nom de nationalité valide.")]
    private ?string $nationality = null;

    #[ORM\Column(length: 255)]
    private ?string $team_color = null;

    /**
     * @var Collection<int, Laptime>
     */
    #[ORM\OneToMany(targetEntity: Laptime::class, mappedBy: 'pilot', orphanRemoval: true)]
    private Collection $laptimes;

    #[ORM\OneToOne(mappedBy: 'recordHolder', cascade: ['persist', 'remove'])]
    private ?Trackrecord $trackrecord = null;

    #[ORM\Column(length: 255)]
    private ?string $photo = null;

    public function __construct()
    {
        $this->laptimes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getTeam(): ?string
    {
        return $this->team;
    }

    public function setTeam(string $team): static
    {
        $this->team = $team;

        return $this;
    }

    public function getDriverNumber(): ?string
    {
        return $this->driver_number;
    }

    public function setDriverNumber(string $driver_number): static
    {
        $this->driver_number = $driver_number;

        return $this;
    }

    public function getNationality(): ?string
    {
        return $this->nationality;
    }

    public function setNationality(string $nationality): static
    {
        $this->nationality = $nationality;

        return $this;
    }

    public function getTeamColor(): ?string
    {
        return $this->team_color;
    }

    public function setTeamColor(string $team_color): static
    {
        $this->team_color = $team_color;

        return $this;
    }

    /**
     * @return Collection<int, Laptime>
     */
    public function getLaptimes(): Collection
    {
        return $this->laptimes;
    }

    public function addLaptime(Laptime $laptime): static
    {
        if (!$this->laptimes->contains($laptime)) {
            $this->laptimes->add($laptime);
            $laptime->setPilot($this);
        }

        return $this;
    }

    public function removeLaptime(Laptime $laptime): static
    {
        if ($this->laptimes->removeElement($laptime)) {
            // set the owning side to null (unless already changed)
            if ($laptime->getPilot() === $this) {
                $laptime->setPilot(null);
            }
        }

        return $this;
    }

    public function getTrackrecord(): ?Trackrecord
    {
        return $this->trackrecord;
    }

    public function setTrackrecord(Trackrecord $trackrecord): static
    {
        // set the owning side of the relation if necessary
        if ($trackrecord->getRecordHolder() !== $this) {
            $trackrecord->setRecordHolder($this);
        }

        $this->trackrecord = $trackrecord;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(string $photo): static
    {
        $this->photo = $photo;

        return $this;
    }
}
