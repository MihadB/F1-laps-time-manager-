<?php

namespace App\Entity;

use App\Repository\SessionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: SessionRepository::class)]
class Session
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom du circuit ne peut pas être vide.")]
    private ?string $circuit = null;

    #[ORM\Column]
    #[Assert\NotNull(message: "La date de la session est obligatoire.")]
    #[Assert\GreaterThanOrEqual("today", message: "La session ne peut pas être programmée dans le passé.")]
    private ?\DateTime $session_date = null;

    #[ORM\Column(length: 255)]
    private ?string $weather = null;

    #[ORM\Column]
    private ?bool $is_active = null;

    /**
     * @var Collection<int, Laptime>
     */
    #[ORM\OneToMany(targetEntity: Laptime::class, mappedBy: 'session', orphanRemoval: true)]
    private Collection $laptimes;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'managedSessions')]
    private Collection $managers;

    #[ORM\OneToOne(mappedBy: 'session', cascade: ['persist', 'remove'])]
    private ?Trackrecord $trackrecord = null;

    public function __construct()
    {
        $this->laptimes = new ArrayCollection();
        $this->managers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getCircuit(): ?string
    {
        return $this->circuit;
    }

    public function setCircuit(string $circuit): static
    {
        $this->circuit = $circuit;

        return $this;
    }

    public function getSessionDate(): ?\DateTime
    {
        return $this->session_date;
    }

    public function setSessionDate(\DateTime $session_date): static
    {
        $this->session_date = $session_date;

        return $this;
    }

    public function getWeather(): ?string
    {
        return $this->weather;
    }

    public function setWeather(string $weather): static
    {
        $this->weather = $weather;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->is_active;
    }

    public function setIsActive(bool $is_active): static
    {
        $this->is_active = $is_active;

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
            $laptime->setSession($this);
        }

        return $this;
    }

    public function removeLaptime(Laptime $laptime): static
    {
        if ($this->laptimes->removeElement($laptime)) {
            // set the owning side to null (unless already changed)
            if ($laptime->getSession() === $this) {
                $laptime->setSession(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getManagers(): Collection
    {
        return $this->managers;
    }

    public function addManager(User $manager): static
    {
        if (!$this->managers->contains($manager)) {
            $this->managers->add($manager);
            $manager->addManagedSession($this);
        }

        return $this;
    }

    public function removeManager(User $manager): static
    {
        if ($this->managers->removeElement($manager)) {
            $manager->removeManagedSession($this);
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
        if ($trackrecord->getSession() !== $this) {
            $trackrecord->setSession($this);
        }

        $this->trackrecord = $trackrecord;

        return $this;
    }
}
