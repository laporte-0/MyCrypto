<?php

namespace App\Entity;

use App\Repository\PortfolioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PortfolioRepository::class)]
class Portfolio
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'portfolios')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Member $createur = null;

    #[ORM\Column]
    private ?bool $publiee = null;

    /**
     * @var Collection<int, CryptoAsset>
     */
    #[ORM\ManyToMany(targetEntity: CryptoAsset::class, inversedBy: 'portfolios')]
    private Collection $cryptoAssets;

    public function __construct()
    {
        $this->cryptoAssets = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getCreateur(): ?Member
    {
        return $this->createur;
    }

    public function setCreateur(?Member $createur): static
    {
        $this->createur = $createur;

        return $this;
    }

    public function isPubliee(): ?bool
    {
        return $this->publiee;
    }

    public function setPubliee(bool $publiee): static
    {
        $this->publiee = $publiee;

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
        }

        return $this;
    }

    public function removeCryptoAsset(CryptoAsset $cryptoAsset): static
    {
        $this->cryptoAssets->removeElement($cryptoAsset);

        return $this;
    }
}
