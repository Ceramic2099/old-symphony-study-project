<?php

namespace App\Entity;

use App\Repository\GoodsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GoodsRepository::class)]
class Goods
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $img = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?bool $activ = null;

    #[ORM\ManyToMany(targetEntity: Seller::class, inversedBy: 'goods')]
    #[ORM\JoinTable(name: 'goods_seller')]
    private Collection $seller;

    #[ORM\Column]
    private ?int $price = null;

    #[ORM\Column(nullable: true)]
    private ?int $disc_price = null;

    #[ORM\Column]
    private ?int $count = null;

    #[ORM\ManyToOne(inversedBy: 'goods')]
    private ?Catalog $catalog = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $keyfeature = null;

    #[ORM\OneToMany(mappedBy: 'goods', targetEntity: Feedback::class)]
    private Collection $Feedback;

    #[ORM\Column]
    private ?int $new_index = null;

    #[ORM\Column]
    private ?int $popular_index = null;

    public function __construct()
    {
        $this->seller = new ArrayCollection();
        $this->Feedback = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getImg(): ?string
    {
        return $this->img;
    }

    public function setImg(?string $img): self
    {
        $this->img = $img;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function isActiv(): ?bool
    {
        return $this->activ;
    }

    public function setActiv(bool $activ): self
    {
        $this->activ = $activ;

        return $this;
    }

    /**
     * @return Collection<int, Seller>
     */
    public function getSeller(): Collection
    {
        return $this->seller;
    }

    public function addSeller(Seller $seller): self
    {
        if (!$this->seller->contains($seller)) {
            $this->seller->add($seller);
        }

        return $this;
    }

    public function removeSeller(Seller $seller): self
    {
        $this->seller->removeElement($seller);

        return $this;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(int $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getDiscPrice(): ?int
    {
        return $this->disc_price;
    }

    public function setDiscPrice(?int $disc_price): self
    {
        $this->disc_price = $disc_price;

        return $this;
    }

    public function getCount(): ?int
    {
        return $this->count;
    }

    public function setCount(int $count): self
    {
        $this->count = $count;

        return $this;
    }

    public function getCatalog(): ?Catalog
    {
        return $this->catalog;
    }

    public function setCatalog(?Catalog $catalog): self
    {
        $this->catalog = $catalog;

        return $this;
    }

    public function getKeyfeature(): ?string
    {
        return $this->keyfeature;
    }

    public function setKeyfeature(?string $keyfeature): self
    {
        $this->keyfeature = $keyfeature;

        return $this;
    }

    /**
     * @return Collection<int, Feedback>
     */
    public function getFeedback(): Collection
    {
        return $this->Feedback;
    }

    public function addFeedback(Feedback $feedback): self
    {
        if (!$this->Feedback->contains($feedback)) {
            $this->Feedback->add($feedback);
            $feedback->setGoods($this);
        }

        return $this;
    }

    public function removeFeedback(Feedback $feedback): self
    {
        if ($this->Feedback->removeElement($feedback)) {
            // set the owning side to null (unless already changed)
            if ($feedback->getGoods() === $this) {
                $feedback->setGoods(null);
            }
        }

        return $this;
    }

    public function getNewIndex(): ?int
    {
        return $this->new_index;
    }

    public function setNewIndex(int $new_index): self
    {
        $this->new_index = $new_index;

        return $this;
    }

    public function getPopularIndex(): ?int
    {
        return $this->popular_index;
    }

    public function setPopularIndex(int $popular_index): self
    {
        $this->popular_index = $popular_index;

        return $this;
    }

}
