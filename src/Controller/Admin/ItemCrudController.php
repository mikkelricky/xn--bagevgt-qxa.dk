<?php

namespace App\Controller\Admin;

use App\Entity\Item;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use NumberFormatter;

class ItemCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Item::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            NumberField::new('weight', 'Weight (kg/m³)')
                ->setCustomOption(NumberField::OPTION_NUM_DECIMALS, 6)
                ->setCustomOption(NumberField::OPTION_ROUNDING_MODE, NumberFormatter::ROUND_HALFUP)
                ->setCustomOption(NumberField::OPTION_STORED_AS_STRING, true),
            AssociationField::new('measurements'),
        ];
    }
}
