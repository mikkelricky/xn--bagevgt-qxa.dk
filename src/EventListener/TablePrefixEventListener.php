<?php

namespace App\EventListener;

use Doctrine\ORM\Event\LoadClassMetadataEventArgs;
use Doctrine\ORM\Mapping\ClassMetadataInfo;

// @see https://medium.com/@kcmueller/symfony-how-to-add-table-prefixes-with-doctrine-c7feff6ab95
class TablePrefixEventListener
{
    public function loadClassMetadata(LoadClassMetadataEventArgs $eventArgs): void
    {
        return;
        $classMetadata = $eventArgs->getClassMetadata();

        if (!$classMetadata->isInheritanceTypeSingleTable() || $classMetadata->getName() === $classMetadata->rootEntityName) {
            $classMetadata->setPrimaryTable([
                'name' => $this->getPrefix($classMetadata->getName(), $classMetadata->getTableName()).$classMetadata->getTableName(),
            ]);
        }

        foreach ($classMetadata->getAssociationMappings() as $fieldName => $mapping) {
            if (ClassMetadataInfo::MANY_TO_MANY === $mapping['type'] && $mapping['isOwningSide']) {
                $mappedTableName = $mapping['joinTable']['name'];
                $classMetadata->associationMappings[$fieldName]['joinTable']['name'] = $this->getPrefix($mapping['targetEntity'], $mappedTableName).$mappedTableName;
            }
        }
    }

    protected function getPrefix(string $className, string $tableName): string
    {
        return 'xn__bagevgt_qxa_dk_';
    }
}
