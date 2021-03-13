<?php

namespace App\Controller\Admin;

use App\Entity\Item;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use NumberFormatter;

class ItemCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Item::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->remove(Crud::PAGE_INDEX, Action::NEW)
            ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            NumberField::new('weight', 'Weight (kg/m³)')
                ->setCustomOption(NumberField::OPTION_NUM_DECIMALS, 6)
                ->setCustomOption(NumberField::OPTION_ROUNDING_MODE, NumberFormatter::ROUND_HALFUP)
                ->setCustomOption(NumberField::OPTION_STORED_AS_STRING, true)
                ->setFormTypeOptions(['disabled' => true]),
            AssociationField::new('measurements')
                ->setFormTypeOptions(['disabled' => true]),
            DateTimeField::new('createdAt')
                ->setFormTypeOptions(['disabled' => true]),
            DateTimeField::new('updatedAt')
                ->setFormTypeOptions(['disabled' => true]),
        ];
    }
}
