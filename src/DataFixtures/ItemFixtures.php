<?php

namespace App\DataFixtures;

use App\Entity\Item;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ItemFixtures extends Fixture
{
    public function load(ObjectManager $manager)
    {
        $item = (new Item())
            ->setName('Water')
            ->setWeight(1000 * 1);
        $manager->persist($item);

        $item = (new Item())
            ->setName('Rapeseed oil')
            // @see https://www.aqua-calc.com/calculate/volume-to-weight-temperature-dependent/substance/rapeseed-blank-oil
            ->setWeight(1000 * 9.1);
        $manager->persist($item);

        $item = (new Item())
            ->setName('Butter')
            // @see https://dairyfarmersofcanada.ca/en/canadian-goodness/do-more-milk/basics-how-measure-butter
            ->setWeight(1000 * (454 / 500));
        $manager->persist($item);

        $manager->flush();
    }
}
