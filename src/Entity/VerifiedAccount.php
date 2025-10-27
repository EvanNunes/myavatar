<?php

namespace App\Entity;

use App\Repository\VerifiedAccountRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VerifiedAccountRepository::class)]
class VerifiedAccount
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $suffixe = null;

    #[ORM\ManyToOne(inversedBy: 'verifiedAccounts')]
    private ?Utilisateur $user = null;

    #[ORM\ManyToOne(inversedBy: 'verifiedAccounts')]
    private ?VerifiedSite $site = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSuffixe(): ?string
    {
        return $this->suffixe;
    }

    public function setSuffixe(string $suffixe): static
    {
        $this->suffixe = $suffixe;

        return $this;
    }

    public function getUser(): ?Utilisateur
    {
        return $this->user;
    }

    public function setUser(?Utilisateur $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getSite(): ?VerifiedSite
    {
        return $this->site;
    }

    public function setSite(?VerifiedSite $site): static
    {
        $this->site = $site;

        return $this;
    }
}
