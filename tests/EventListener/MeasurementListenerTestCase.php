<?php

namespace App\Tests\EventListener;

use App\Entity\Measurement;
use App\Tests\BaseTestCase;

class MeasurementListenerTestCase extends BaseTestCase
{
    public function testMeasurementCreatesItem()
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
        $this->assertSame(
            $this->decimalHelper->getFixed($item, 'weight', 1000),
            $this->decimalHelper->getFixed($item, 'weight'),
        );

        // Update the measurement
        $measurement->setMassAmount(500);
        $this->entityManager->persist($measurement);
        $this->entityManager->flush();

        $this->assertSame(1, $item->getMeasurements()->count());
        $this->assertSame(
            $this->decimalHelper->getFixed($item, 'weight', 500),
            $this->decimalHelper->getFixed($item, 'weight'),
        );

        // Create new measurement.
        $measurement = (new Measurement())
            ->setItem($item)
            ->setVolumeUnit($volumeUnit)
            ->setVolumeAmount(1)
            ->setMassUnit($massUnit)
            ->setMassAmount(1000)
        ;
        $this->entityManager->persist($measurement);
        $this->entityManager->flush();

        $this->assertSame(2, $item->getMeasurements()->count());
        $this->assertSame(
            $this->decimalHelper->getFixed($item, 'weight', 750),
            $this->decimalHelper->getFixed($item, 'weight'),
        );

        $this->entityManager->remove($measurement);
        $this->entityManager->flush();

        $this->assertSame(1, $item->getMeasurements()->count());
        $this->assertSame(
            $this->decimalHelper->getFixed($item, 'weight', 500),
            $this->decimalHelper->getFixed($item, 'weight'),
        );
    }
}
