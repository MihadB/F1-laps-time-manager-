<?php

namespace App\Entity;

use App\Repository\LaptimeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LaptimeRepository::class)]
class Laptime
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $time = null;

    #[ORM\Column]
    private ?int $lap_number = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(length: 255)]
    private ?string $type_compound = null;

    #[ORM\Column]
    private ?bool $is_valid = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 6, scale: 3)]
    #[Assert\Positive(message: "Le temps du secteur 1 doit être supérieur à 0.")]
    #[Assert\NotBlank]
    private ?string $sector1 = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 6, scale: 3)]
    #[Assert\Positive(message: "Le temps du secteur 1 doit être supérieur à 0.")]
    #[Assert\NotBlank]
    private ?string $sector2 = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 6, scale: 3)]
    #[Assert\Positive(message: "Le temps du secteur 1 doit être supérieur à 0.")]
    #[Assert\NotBlank]
    private ?string $sector3 = null;

    #[ORM\ManyToOne(inversedBy: 'laptimes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pilot $pilot = null;

    #[ORM\ManyToOne(inversedBy: 'laptimes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Session $session = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTime(): ?string
    {
        return $this->time;
    }

    public function setTime(string $time): static
    {
        $this->time = $time;

        return $this;
    }

    public function getLapNumber(): ?int
    {
        return $this->lap_number;
    }

    public function setLapNumber(int $lap_number): static
    {
        $this->lap_number = $lap_number;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getTypeCompound(): ?string
    {
        return $this->type_compound;
    }

    public function setTypeCompound(string $type_compound): static
    {
        $this->type_compound = $type_compound;

        return $this;
    }

    public function isValid(): ?bool
    {
        return $this->is_valid;
    }

    public function setIsValid(bool $is_valid): static
    {
        $this->is_valid = $is_valid;

        return $this;
    }

    public function getSector1(): ?string
    {
        return $this->sector1;
    }

    public function setSector1(string $sector1): static
    {
        $this->sector1 = $sector1;

        return $this;
    }

    public function getSector2(): ?string
    {
        return $this->sector2;
    }

    public function setSector2(string $sector2): static
    {
        $this->sector2 = $sector2;

        return $this;
    }

    public function getSector3(): ?string
    {
        return $this->sector3;
    }

    public function setSector3(string $sector3): static
    {
        $this->sector3 = $sector3;

        return $this;
    }

    public function getPilot(): ?Pilot
    {
        return $this->pilot;
    }

    public function setPilot(?Pilot $pilot): static
    {
        $this->pilot = $pilot;

        return $this;
    }

    public function getSession(): ?Session
    {
        return $this->session;
    }

    public function setSession(?Session $session): static
    {
        $this->session = $session;

        return $this;
    }
}
