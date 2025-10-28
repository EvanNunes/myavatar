<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_LOGIN', fields: ['login'])]
#[UniqueEntity('login', message: "Le login doit être unique")]
#[UniqueEntity('adresseEmail', message: "L'email doit être unique")]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $login = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $adresseEmail = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $photoProfil = null;

    #[ORM\Column(length: 255)]
    private ?string $mailHash = null;

    #[ORM\Column]
    private ?bool $masquer = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $aPropos = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lieu = null;

    /**
     * @var Collection<int, Interets>
     */
    #[ORM\ManyToMany(targetEntity: Interets::class, inversedBy: 'utilisateurs')]
    private Collection $interets;

    /**
     * @var Collection<int, VerifiedAccount>
     */
    #[ORM\OneToMany(targetEntity: VerifiedAccount::class, mappedBy: 'user')]
    private Collection $verifiedAccounts;

    #[ORM\Column]
    private array $liens = [];

    public function __construct()
    {
        $this->interets = new ArrayCollection();
        $this->verifiedAccounts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(string $login): static
    {
        $this->login = $login;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->login;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getAdresseEmail(): ?string
    {
        return $this->adresseEmail;
    }

    public function setAdresseEmail(string $adresseEmail): static
    {
        $this->adresseEmail = $adresseEmail;

        return $this;
    }

    public function getPhotoProfil(): ?string
    {
        return $this->photoProfil;
    }

    public function setPhotoProfil(?string $photoProfil): static
    {
        $this->photoProfil = $photoProfil;

        return $this;
    }

    public function getMailHash(): ?string
    {
        return $this->mailHash;
    }

    public function setMailHash(string $mailHash): static
    {
        $this->mailHash = $mailHash;

        return $this;
    }

    public function isMasquer(): ?bool
    {
        return $this->masquer;
    }

    public function setMasquer(bool $masquer): static
    {
        $this->masquer = $masquer;

        return $this;
    }

    public function getAPropos(): ?string
    {
        return $this->aPropos;
    }

    public function setAPropos(?string $aPropos): static
    {
        $this->aPropos = $aPropos;

        return $this;
    }

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(?string $lieu): static
    {
        $this->lieu = $lieu;

        return $this;
    }

    /**
     * @return Collection<int, Interets>
     */
    public function getInterets(): Collection
    {
        return $this->interets;
    }

    public function addInteret(Interets $interet): static
    {
        if (!$this->interets->contains($interet)) {
            $this->interets->add($interet);
        }

        return $this;
    }

    public function removeInteret(Interets $interet): static
    {
        $this->interets->removeElement($interet);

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
            $verifiedAccount->setUser($this);
        }

        return $this;
    }

    public function removeVerifiedAccount(VerifiedAccount $verifiedAccount): static
    {
        if ($this->verifiedAccounts->removeElement($verifiedAccount)) {
            // set the owning side to null (unless already changed)
            if ($verifiedAccount->getUser() === $this) {
                $verifiedAccount->setUser(null);
            }
        }

        return $this;
    }

    public function getLiens(): array
    {
        return $this->liens;
    }

    public function setLiens(array $liens): static
    {
        $this->liens = $liens;

        return $this;
    }

    public function setLien(string $ancienNom, string $nom, string $url) : bool {
        if($ancienNom == $nom || !array_key_exists($nom, $this->liens)) {
            $this->removeLien($ancienNom);
            $this->liens[$nom] = $url;
            return true;
        }
        return false;
    }

    public function addLien(string $nom, string $url) : bool {
        if(!array_key_exists($nom, $this->liens)) {
            $this->liens[$nom] = $url;
            return true;
        }
        return false;
    }

    public function removeLien($nomLien) : bool {
        if (array_key_exists($nomLien, $this->liens)) {
            unset($this->liens[$nomLien]);
            return true;
        }
        return false;
    }
}
