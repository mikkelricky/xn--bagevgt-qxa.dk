<?php

namespace App\Entity;

use App\Repository\MassUnitRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

/**
 * @ORM\Entity(repositoryClass=MassUnitRepository::class)
 * @ORM\Table(name="xn__bagevgt_qxa_dk_weight_unit")
 */
class MassUnit extends Unit
{
    /**
     * @ORM\Id
     * @ORM\Column(type="string")
     * @Groups({"item"})
     */
    protected ?string $id = null;
}
