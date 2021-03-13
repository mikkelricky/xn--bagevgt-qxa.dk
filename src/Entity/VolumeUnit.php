<?php

namespace App\Entity;

use App\Repository\VolumeUnitRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @ORM\Entity(repositoryClass=VolumeUnitRepository::class)
 * @ORM\Table(name="xn__bagevgt_qxa_dk_volume_unit")
 */
class VolumeUnit extends Unit
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string")
     * @Groups({"item"})
     */
    protected ?string $id = null;
}
