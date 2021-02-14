<?php

namespace App\DataFixtures;

use App\Entity\VolumeUnit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class VolumeUnitFixtures extends Fixture
{
    public function load(ObjectManager $manager)
    {
        $unit = (new VolumeUnit())
            ->setId('mL')
            ->setName('ml')
            ->setFactor(1 / 1000000);
        $manager->persist($unit);

        $unit = (new VolumeUnit())
            ->setId('L')
            ->setName('l')
            ->setFactor(1 / 1000);
        $manager->persist($unit);

        $manager->flush();
    }
}
