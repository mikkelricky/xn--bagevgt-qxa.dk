<?php

namespace App\DataFixtures;

use App\Entity\WeightUnit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class WeightUnitFixture extends Fixture
{
    public function load(ObjectManager $manager)
    {
        $unit = (new WeightUnit())
            ->setId('g')
            ->setName('g')
            ->setFactor(1 / 1000);
        $this->setReference('weight:g', $unit);
        $manager->persist($unit);

        $unit = (new WeightUnit())
            ->setId('kg')
            ->setName('kg')
            ->setFactor(1);
        $this->setReference('weight:kg', $unit);
        $manager->persist($unit);

        $manager->flush();
    }
}
