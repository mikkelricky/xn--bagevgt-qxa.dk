<?php

namespace App\Tests;

use App\Entity\Item;
use App\Entity\MassUnit;
use App\Entity\Measurement;
use App\Entity\VolumeUnit;
use App\Misc\DecimalHelper;
use App\Repository\ItemRepository;
use App\Repository\MassUnitRepository;
use App\Repository\MeasurementRepository;
use App\Repository\VolumeUnitRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class BaseTestCase extends KernelTestCase
{
    /**
     * @var \Doctrine\ORM\EntityManager
     */
    protected $entityManager;

    /**
     * @var ItemRepository
     */
    protected $itemRepository;

    /**
     * @var MeasurementRepository
     */
    protected $measurementRepository;

    /**
     * @var VolumeUnitRepository
     */
    protected $volumeUnitRepository;

    /**
     * @var MassUnitRepository
     */
    protected $massUnitRepository;

    /**
     * @var DecimalHelper
     */
    protected $decimalHelper;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();

        $container = $kernel->getContainer();
        $this->entityManager = $container
            ->get('doctrine')
            ->getManager();
        $this->itemRepository = $this->entityManager->getRepository(Item::class);
        $this->measurementRepository = $this->entityManager->getRepository(Measurement::class);
        $this->volumeUnitRepository = $this->entityManager->getRepository(VolumeUnit::class);
        $this->massUnitRepository = $this->entityManager->getRepository(MassUnit::class);
        $this->decimalHelper = $container->get(DecimalHelper::class);
    }
}
