<?php

namespace App\Controller\Admin;

use App\Entity\Measurement;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use NumberFormatter;

class MeasurementCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Measurement::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('item'),
            NumberField::new('volumeAmount')
                ->setCustomOption(NumberField::OPTION_NUM_DECIMALS, 6)
                ->setCustomOption(NumberField::OPTION_ROUNDING_MODE, NumberFormatter::ROUND_HALFUP)
                ->setCustomOption(NumberField::OPTION_STORED_AS_STRING, true),
            AssociationField::new('volumeUnit'),
            NumberField::new('massAmount')
                ->setCustomOption(NumberField::OPTION_NUM_DECIMALS, 6)
                ->setCustomOption(NumberField::OPTION_ROUNDING_MODE, NumberFormatter::ROUND_HALFUP)
                ->setCustomOption(NumberField::OPTION_STORED_AS_STRING, true),
            AssociationField::new('massUnit'),
            DateTimeField::new('createdAt')
                ->setFormTypeOptions(['disabled' => true]),
            DateTimeField::new('updatedAt')
                ->setFormTypeOptions(['disabled' => true]),
        ];
    }
}
