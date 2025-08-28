<?php

namespace App\Entity;

use App\Repository\ProduktRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProduktRepository::class)]
class Produkt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 128)]
    #[Assert\NotBlank]
    private ?string $imie = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $opis = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Type('integer')]
    #[Assert\Positive]

    private ?int $rozmiar = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getImie(): ?string
    {
        return $this->imie;
    }

    public function setImie(string $imie): static
    {
        $this->imie = $imie;

        return $this;
    }

    public function getOpis(): ?string
    {
        return $this->opis;
    }

    public function setOpis(?string $opis): static
    {
        $this->opis = $opis;

        return $this;
    }

    public function getRozmiar(): ?int
    {
        return $this->rozmiar;
    }

    public function setRozmiar(int $rozmiar): static
    {
        $this->rozmiar = $rozmiar;

        return $this;
    }
}
