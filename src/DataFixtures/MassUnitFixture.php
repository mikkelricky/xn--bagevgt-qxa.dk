<?php

namespace App\DataFixtures;

use App\Entity\MassUnit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class MassUnitFixture extends Fixture implements FixtureGroupInterface
{
    public function load(ObjectManager $manager)
    {
        $unit = (new MassUnit())
            ->setId('kg')
            ->setName('kg')
            ->setFactor(1);
        $this->setReference('weight:kg', $unit);
        $manager->persist($unit);

        $unit = (new MassUnit())
            ->setId('g')
            ->setName('g')
            ->setFactor(1 / 1000);
        $this->setReference('weight:g', $unit);
        $manager->persist($unit);

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['unit'];
    }
}
