<?php

namespace App\Entity;

use App\Repository\ItemRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Bridge\Doctrine\IdGenerator\UlidGenerator;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @ORM\Entity(repositoryClass=ItemRepository::class)
 * @ORM\Table(name="xn__bagevgt_qxa_dk_item")
 */
class Item
{
    use TimestampableEntity;

    /**
     * @ORM\Id
     * @ORM\Column(type="ulid", unique=true)
     * @ORM\GeneratedValue(strategy="CUSTOM")
     * @ORM\CustomIdGenerator(class=UlidGenerator::class)
     * @Groups({"item"})
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"item"})
     */
    private $name;

    /**
     * The weight of the item in kg/m³ (SI units).
     *
     * @ORM\Column(type="decimal", precision=10, scale=6)
     * @Groups({"item"})
     */
    private $weight;

    /**
     * @ORM\OneToMany(targetEntity=Measurement::class, mappedBy="item", orphanRemoval=true)
     */
    private $measurements;

    public function __construct()
    {
        $this->measurements = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->getName() ?? static::class;
    }

    public function getId(): ?string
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

    public function getWeight(): ?string
    {
        return $this->weight;
    }

    public function setWeight(string $weight): self
    {
        $this->weight = $weight;

        return $this;
    }

    /**
     * @return Collection|Measurement[]
     */
    public function getMeasurements(): Collection
    {
        return $this->measurements;
    }

    public function addMeasurement(Measurement $measurement): self
    {
        if (!$this->measurements->contains($measurement)) {
            $this->measurements[] = $measurement;
            $measurement->setItem($this);
        }

        return $this;
    }

    public function removeMeasurement(Measurement $measurement): self
    {
        if ($this->measurements->removeElement($measurement)) {
            // set the owning side to null (unless already changed)
            if ($measurement->getItem() === $this) {
                $measurement->setItem(null);
            }
        }

        return $this;
    }
}
