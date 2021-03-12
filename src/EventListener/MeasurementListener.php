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
            Events::preUpdate,
        ];
    }

    public function prePersist(LifecycleEventArgs $event): void
    {
        $this->compute($event);
    }

    public function preUpdate(LifecycleEventArgs $event): void
    {
        $this->compute($event);
    }

    private $items;

    public function compute(LifecycleEventArgs $event): void
    {
        if (null === $this->items) {
            $this->items = [];
            foreach ($this->itemRepository->findAll() as $item) {
                $this->items[strtolower($item->getName())] = $item;
            }
        }
        $entity = $event->getObject();

        if ($entity instanceof Measurement) {
            $item = $this->items[strtolower($entity->getItemName())] ?? null;

            if (null === $item) {
                $item = (new Item())
                    ->setName($entity->getItemName());
                $this->items[strtolower($item->getName())] = $item;
            }

            $item->addMeasurement($entity);
            $this->itemCalculator->computeWeight($item);
            $event->getObjectManager()->persist($item);
        }
    }
}
