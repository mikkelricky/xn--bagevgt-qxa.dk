<?php

namespace App\DataFixtures;

use App\Entity\Item;
use App\Entity\Measurement;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MeasurementFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager)
    {
//        $measurement = (new Measurement())
//            ->setItemName('Stuff')
//            ->setVolumeAmount(1)
//            ->setVolumeUnit($this->getReference('volume:L'))
//            ->setWeightAmount(1)
//            ->setWeightUnit($this->getReference('weight:kg'));
//        $manager->persist($measurement);
//
//        $measurement = (new Measurement())
//            ->setItemName('Milk')
//            ->setVolumeAmount(1)
//            ->setVolumeUnit($this->getReference('volume:mL'))
//            ->setWeightAmount(1)
//            ->setWeightUnit($this->getReference('weight:g'));
//        $manager->persist($measurement);
//
//        $measurement = (new Measurement())
//            ->setItemName('Milk')
//            ->setVolumeAmount(1)
//            ->setVolumeUnit($this->getReference('volume:L'))
//            ->setWeightAmount(1)
//            ->setWeightUnit($this->getReference('weight:kg'));
//        $manager->persist($measurement);
//
//        $measurement = (new Measurement())
//            ->setItemName('Milk')
//            ->setVolumeAmount(1)
//            ->setVolumeUnit($this->getReference('volume:mL'))
//            ->setWeightAmount(1.5)
//            ->setWeightUnit($this->getReference('weight:g'));
//        $manager->persist($measurement);

        $measurement = (new Item())
            ->setName('Rapeseed oil')
            // @see https://www.aqua-calc.com/calculate/volume-to-weight-temperature-dependent/substance/rapeseed-blank-oil
            ->setWeight(1000 * 9.1);
        $manager->persist($measurement);

        $measurement = (new Measurement())
            ->setItemName('Butter')
            // @see https://dairyfarmersofcanada.ca/en/canadian-goodness/do-more-milk/basics-how-measure-butter
            ->setVolumeAmount(500)
            ->setVolumeUnit($this->getReference('volume:mL'))
            ->setWeightAmount(454)
            ->setWeightUnit($this->getReference('weight:g'));
        $manager->persist($measurement);

        $measurement = (new Measurement())
            ->setItemName('Butter')
            // @see https://dairyfarmersofcanada.ca/en/canadian-goodness/do-more-milk/basics-how-measure-butter
            ->setVolumeAmount(500)
            ->setVolumeUnit($this->getReference('volume:mL'))
            ->setWeightAmount(460)
            ->setWeightUnit($this->getReference('weight:g'));
        $manager->persist($measurement);

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            ItemFixture::class,
            VolumeUnitFixture::class,
            WeightUnitFixture::class,
        ];
    }
}
