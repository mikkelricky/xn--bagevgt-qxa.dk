<?php

namespace App\EventListener;

use App\Entity\Item;
use App\Entity\Measurement;
use App\Misc\ItemCalculator;
use App\Repository\ItemRepository;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class MeasurementListener implements EventSubscriber
{
    /**
     * @var ItemRepository
     */
    private $itemRepository;

    /**
     * @var
     */
    private $itemCalculator;

    public function __construct(ItemRepository $itemRepository, ItemCalculator $itemCalculator)
    {
        $this->itemRepository = $itemRepository;
        $this->itemCalculator = $itemCalculator;
    }

    public function getSubscribedEvents()
    {
        return [
            Events::prePersist,
        ];
    }

    public function prePersist(LifecycleEventArgs $event): void
    {
        $entity = $event->getObject();

        if ($entity instanceof Measurement) {
            $item = $this->itemRepository->findOneByName($entity->getItemName());

            if (null === $item) {
                $item = (new Item())
                    ->setName($entity->getItemName());
            }

            $item->addMeasurement($entity);
            $event->getObjectManager()->persist($item);
        } elseif ($entity instanceof Item) {
            $this->itemCalculator->computeWeight($entity);
            $event->getObjectManager()->persist($entity);
        }
    }
}
