<?php

namespace App\Controller\Admin;

use App\Entity\VolumeUnit;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use NumberFormatter;

class VolumeUnitCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return VolumeUnit::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('name'),
            NumberField::new('factor')
                ->setCustomOption(NumberField::OPTION_NUM_DECIMALS, 6)
                ->setCustomOption(NumberField::OPTION_ROUNDING_MODE, NumberFormatter::ROUND_HALFUP)
                ->setCustomOption(NumberField::OPTION_STORED_AS_STRING, true),
            DateTimeField::new('createdAt')
                ->setFormTypeOptions(['disabled' => true]),
            DateTimeField::new('updatedAt')
                ->setFormTypeOptions(['disabled' => true]),
        ];
    }
}
