<?php

namespace App\Entity;

use App\Repository\WalletRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WalletRepository::class)]
class Wallet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    /**
     * @var Collection<int, CryptoAsset>
     */
    #[ORM\OneToMany(targetEntity: CryptoAsset::class, mappedBy: 'wallet', orphanRemoval: true)]
    private Collection $cryptoAssets;

    #[ORM\OneToOne(mappedBy: 'wallet', cascade: ['persist', 'remove'])]
    private ?Member $member = null;

    public function __construct()
    {
        $this->cryptoAssets = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, CryptoAsset>
     */
    public function getCryptoAssets(): Collection
    {
        return $this->cryptoAssets;
    }

    public function addCryptoAsset(CryptoAsset $cryptoAsset): static
    {
        if (!$this->cryptoAssets->contains($cryptoAsset)) {
            $this->cryptoAssets->add($cryptoAsset);
            $cryptoAsset->setWallet($this);
        }

        return $this;
    }

    public function removeCryptoAsset(CryptoAsset $cryptoAsset): static
    {
        if ($this->cryptoAssets->removeElement($cryptoAsset)) {
            
            if ($cryptoAsset->getWallet() === $this) {
                $cryptoAsset->setWallet(null);
            }
        }

        return $this;
    }

    public function getMember(): ?Member
    {
        return $this->member;
    }

    public function setMember(Member $member): static
    {
        
        if ($member->getWallet() !== $this) {
            $member->setWallet($this);
        }

        $this->member = $member;

        return $this;
    }
    public function __toString(): string
    {
        
        if ($this->getName()) {
            return $this->getName();
        }
        
        return 'Wallet #'.$this->getId();
    }
}
