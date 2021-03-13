<?php

namespace App\Misc;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\MappingException;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

class DecimalHelper
{
    private PropertyAccessorInterface $propertyAccessor;

    private EntityManagerInterface $entityManager;

    public function __construct(PropertyAccessorInterface $propertyAccessor, EntityManagerInterface $entityManager)
    {
        $this->propertyAccessor = $propertyAccessor;
        $this->entityManager = $entityManager;
    }

    public function getFixed($entity, string $property, $overrideValue = null): ?string
    {
        $value = $overrideValue ?? $this->propertyAccessor->getValue($entity, $property);
        if (null === $value) {
            return null;
        }

        $metadata = $this->entityManager->getClassMetadata(get_class($entity));
        $mapping = $metadata->getFieldMapping($property);
        $type = $mapping['type'] ?? null;
        if ('decimal' !== $type) {
            throw new MappingException(sprintf('Mapping must be of type decimal; %s found.', $type ?? 'null'));
        }
        $decimals = $mapping['scale'] ?? 4;

        return number_format($value, $decimals, '.', null);
    }
}
