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
            Events::preRemove,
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

    public function preRemove(LifecycleEventArgs $event): void
    {
        $this->compute($event, true);
    }

    private $items;

    public function compute(LifecycleEventArgs $event, bool $isRemove = false): void
    {
        $entity = $event->getObject();

        if ($entity instanceof Measurement) {
            $item = $this->getItem($entity);
            if (null === $item) {
                $item = (new Item())
                    ->setName($entity->getItemName());
                $this->items[strtolower($item->getName())] = $item;
            }
            $entity->setItemName($item->getName());

            // This is a hack. We should listen on the measurement collection.
            if ($isRemove) {
                $item->getMeasurements()->removeElement($entity);
            } else {
                $item->addMeasurement($entity);
            }
            $this->itemCalculator->computeWeight($item);
            $event->getObjectManager()->persist($item);
        }
    }

    private function getItem(Measurement $measurement): ?Item
    {
        if (null === $this->items) {
            $this->items = [];
            foreach ($this->itemRepository->findAll() as $item) {
                $this->items[strtolower($item->getName())] = $item;
            }
        }

        return $measurement->getItem() ?? $this->items[strtolower($measurement->getItemName())] ?? null;
    }
}
