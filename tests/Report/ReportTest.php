<?php

namespace App\Tests\Report;

use App\Entity\Item;
use App\Entity\Measurement;
use App\Entity\VolumeUnit;
use App\Entity\WeightUnit;
use App\Misc\DecimalHelper;
use App\Repository\ItemRepository;
use App\Repository\MeasurementRepository;
use App\Repository\VolumeUnitRepository;
use App\Repository\WeightUnitRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ReportTest extends KernelTestCase
{
    /**
     * @var \Doctrine\ORM\EntityManager
     */
    private $entityManager;

    /**
     * @var ItemRepository
     */
    private $itemRepository;

    /**
     * @var MeasurementRepository
     */
    private $measurementRepository;

    /**
     * @var VolumeUnitRepository
     */
    private $volumeUnitRepository;

    /**
     * @var WeightUnitRepository
     */
    private $weightUnitRepository;

    /**
     * @var DecimalHelper
     */
    private $decimalHelper;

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
        $this->weightUnitRepository = $this->entityManager->getRepository(WeightUnit::class);
        $this->decimalHelper = $container->get(DecimalHelper::class);
    }

    public function testCreatesItemByName()
    {
        $numberOfMeasurements = count($this->measurementRepository->findAll());
        $volumeUnit = $this->entityManager->getRepository(VolumeUnit::class)->find('L');
        $weightUnit = $this->entityManager->getRepository(WeightUnit::class)->find('g');

        $this->assertNotNull($volumeUnit);
        $this->assertNotNull($weightUnit);

        $itemName = uniqid(__METHOD__, true);
        $this->assertNull($this->itemRepository->findOneBy(['name' => $itemName]));

        $measurement = (new Measurement())
            ->setItemName($itemName)
            ->setVolumeUnit($volumeUnit)
            ->setVolumeAmount(1)
            ->setWeightUnit($weightUnit)
            ->setWeightAmount(1000)
        ;
        $this->entityManager->persist($measurement);
        $this->entityManager->flush();

        $this->assertCount($numberOfMeasurements + 1, $this->measurementRepository->findAll());

        $item = $this->itemRepository->findOneBy(['name' => $itemName]);
        $this->assertNotNull($item);

        $this->assertSame(1, $item->getMeasurements()->count());
    }

    public function testAddsToItemByName()
    {
        $numberOfMeasurements = count($this->measurementRepository->findAll());
        $volumeUnit = $this->entityManager->getRepository(VolumeUnit::class)->find('L');
        $weightUnit = $this->entityManager->getRepository(WeightUnit::class)->find('g');

        $this->assertNotNull($volumeUnit);
        $this->assertNotNull($weightUnit);

        $itemName = uniqid(__METHOD__, true);
        $this->assertNull($this->itemRepository->findOneBy(['name' => $itemName]));

        $measurement = (new Measurement())
            ->setItemName($itemName)
            ->setVolumeUnit($volumeUnit)
            ->setVolumeAmount(1)
            ->setWeightUnit($weightUnit)
            ->setWeightAmount(1000)
        ;
        $this->entityManager->persist($measurement);
        $this->entityManager->flush();

        $measurement = (new Measurement())
            ->setItemName($itemName)
            ->setVolumeUnit($volumeUnit)
            ->setVolumeAmount(1)
            ->setWeightUnit($weightUnit)
            ->setWeightAmount(999)
        ;
        $this->entityManager->persist($measurement);
        $this->entityManager->flush();

        $this->assertCount($numberOfMeasurements + 2, $this->measurementRepository->findAll());

        $item = $this->itemRepository->findOneBy(['name' => $itemName]);
        $this->assertNotNull($item);

        $this->assertSame(2, $item->getMeasurements()->count());

        $this->assertSame(
            $this->decimalHelper->getFixed($item, 'weight', 999.5),
            $this->decimalHelper->getFixed($item, 'weight'),
        );
    }
}
