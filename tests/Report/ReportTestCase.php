<?php

namespace App\Tests\Report;

use App\Entity\MassUnit;
use App\Entity\Measurement;
use App\Entity\VolumeUnit;
use App\Tests\BaseTestCase;

class ReportTestCase extends BaseTestCase
{
    public function testCreatesItemByName()
    {
        $numberOfMeasurements = count($this->measurementRepository->findAll());
        $volumeUnit = $this->volumeUnitRepository->find('L');
        $massUnit = $this->massUnitRepository->find('g');

        $this->assertNotNull($volumeUnit);
        $this->assertNotNull($massUnit);

        $itemName = uniqid(__METHOD__, true);
        $this->assertNull($this->itemRepository->findOneBy(['name' => $itemName]));

        $measurement = (new Measurement())
            ->setItemName($itemName)
            ->setVolumeUnit($volumeUnit)
            ->setVolumeAmount(1)
            ->setMassUnit($massUnit)
            ->setMassAmount(1000)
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
        $massUnit = $this->entityManager->getRepository(MassUnit::class)->find('g');

        $this->assertNotNull($volumeUnit);
        $this->assertNotNull($massUnit);

        $itemName = uniqid(__METHOD__, true);
        $this->assertNull($this->itemRepository->findOneBy(['name' => $itemName]));

        $measurement = (new Measurement())
            ->setItemName($itemName)
            ->setVolumeUnit($volumeUnit)
            ->setVolumeAmount(1)
            ->setMassUnit($massUnit)
            ->setMassAmount(1000)
        ;
        $this->entityManager->persist($measurement);
        $this->entityManager->flush();

        $measurement = (new Measurement())
            ->setItemName($itemName)
            ->setVolumeUnit($volumeUnit)
            ->setVolumeAmount(1)
            ->setMassUnit($massUnit)
            ->setMassAmount(999)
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
