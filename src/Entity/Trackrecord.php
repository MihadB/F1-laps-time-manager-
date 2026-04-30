<?php

namespace App\Entity;

use App\Repository\TrackrecordRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TrackrecordRepository::class)]
class Trackrecord
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $fastest_lap = null;

    #[ORM\Column]
    private ?\DateTime $record_date = null;

    #[ORM\OneToOne(inversedBy: 'trackrecord', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Session $session = null;

    #[ORM\OneToOne(inversedBy: 'trackrecord', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pilot $recordHolder = null;

 

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFastestLap(): ?string
    {
        return $this->fastest_lap;
    }

    public function setFastestLap(string $fastest_lap): static
    {
        $this->fastest_lap = $fastest_lap;

        return $this;
    }

    public function getRecordDate(): ?\DateTime
    {
        return $this->record_date;
    }

    public function setRecordDate(\DateTime $record_date): static
    {
        $this->record_date = $record_date;

        return $this;
    }

    public function getSession(): ?Session
    {
        return $this->session;
    }

    public function setSession(Session $session): static
    {
        $this->session = $session;

        return $this;
    }

    public function getRecordHolder(): ?Pilot
    {
        return $this->recordHolder;
    }

    public function setRecordHolder(Pilot $recordHolder): static
    {
        $this->recordHolder = $recordHolder;

        return $this;
    }


}
