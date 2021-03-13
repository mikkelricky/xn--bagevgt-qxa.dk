<?php

namespace App\Entity;

use App\Repository\WeightUnitRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @ORM\Entity(repositoryClass=WeightUnitRepository::class)
 * @ORM\Table(name="xn__bagevgt_qxa_dk_weight_unit")
 * @UniqueEntity(fields={"id"})
 */
class WeightUnit
{
    use TimestampableEntity;

    /**
     * @ORM\Id
     * @ORM\Column(type="string")
     * @Groups({"item"})
     */
    private ?string $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Groups({"item"})
     */
    private ?string $name;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=6)
     * @Groups({"item"})
     */
    private ?string $factor = '1.000000';

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(string $id): self
    {
        $this->id = $id;

        return $this;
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

    public function getFactor(): ?string
    {
        return $this->factor;
    }

    public function setFactor(string $factor): self
    {
        $this->factor = $factor;

        return $this;
    }
}
