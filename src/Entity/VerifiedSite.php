<?php

namespace App\Entity;

use App\Repository\VerifiedSiteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VerifiedSiteRepository::class)]
class VerifiedSite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $baseUrl = null;

    /**
     * @var Collection<int, VerifiedAccount>
     */
    #[ORM\OneToMany(targetEntity: VerifiedAccount::class, mappedBy: 'site')]
    private Collection $verifiedAccounts;

    public function __construct()
    {
        $this->verifiedAccounts = new ArrayCollection();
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

    public function getBaseUrl(): ?string
    {
        return $this->baseUrl;
    }

    public function setBaseUrl(string $baseUrl): static
    {
        $this->baseUrl = $baseUrl;

        return $this;
    }

    /**
     * @return Collection<int, VerifiedAccount>
     */
    public function getVerifiedAccounts(): Collection
    {
        return $this->verifiedAccounts;
    }

    public function addVerifiedAccount(VerifiedAccount $verifiedAccount): static
    {
        if (!$this->verifiedAccounts->contains($verifiedAccount)) {
            $this->verifiedAccounts->add($verifiedAccount);
            $verifiedAccount->setSite($this);
        }

        return $this;
    }

    public function removeVerifiedAccount(VerifiedAccount $verifiedAccount): static
    {
        if ($this->verifiedAccounts->removeElement($verifiedAccount)) {
            // set the owning side to null (unless already changed)
            if ($verifiedAccount->getSite() === $this) {
                $verifiedAccount->setSite(null);
            }
        }

        return $this;
    }
}
