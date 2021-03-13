<?php

namespace App\Entity;

use App\Repository\MeasurementRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Entity(repositoryClass=MeasurementRepository::class)
 * @ORM\Table(name="xn__bagevgt_qxa_dk_measurement")
 */
class Measurement
{
    use TimestampableEntity;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $itemName;

    /**
     * @ORM\ManyToOne(targetEntity=Item::class, inversedBy="measurements")
     * @ORM\JoinColumn(nullable=false)
     */
    private $item;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=6)
     * @Assert\Positive()
     */
    private $volumeAmount;

    /**
     * @ORM\ManyToOne(targetEntity=VolumeUnit::class)
     * @ORM\JoinColumn(nullable=false)
     * @Assert\NotNull()
     */
    private $volumeUnit;

    /**
     * @ORM\Column(type="decimal", precision=16, scale=6)
     * @Assert\Positive()
     */
    private $massAmount;

    /**
     * @ORM\ManyToOne(targetEntity=MassUnit::class)
     * @ORM\JoinColumn(nullable=false)
     * @Assert\NotNull()
     */
    private $massUnit;

    public function __toString()
    {
        return $this->getItem()->getName();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getItemName(): ?string
    {
        return $this->itemName;
    }

    public function setItemName(string $itemName): self
    {
        $this->itemName = $itemName;

        return $this;
    }

    public function getItem(): ?Item
    {
        return $this->item;
    }

    public function setItem(?Item $item): self
    {
        $this->item = $item;

        return $this;
    }

    public function getVolumeAmount(): ?string
    {
        return $this->volumeAmount;
    }

    public function setVolumeAmount(string $volumeAmount): self
    {
        $this->volumeAmount = $volumeAmount;

        return $this;
    }

    public function getVolumeUnit(): ?VolumeUnit
    {
        return $this->volumeUnit;
    }

    public function setVolumeUnit(VolumeUnit $volumeUnit): self
    {
        $this->volumeUnit = $volumeUnit;

        return $this;
    }

    public function getMassAmount(): ?string
    {
        return $this->massAmount;
    }

    public function setMassAmount(string $massAmount): self
    {
        $this->massAmount = $massAmount;

        return $this;
    }

    public function getMassUnit(): ?MassUnit
    {
        return $this->massUnit;
    }

    public function setMassUnit(MassUnit $massUnit): self
    {
        $this->massUnit = $massUnit;

        return $this;
    }
}
