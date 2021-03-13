<?php

namespace App\Form;

use App\Entity\Item;
use App\Entity\Measurement;
use App\Entity\VolumeUnit;
use App\Entity\WeightUnit;
use App\Repository\ItemRepository;
use App\Repository\VolumeUnitRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MeasurementType extends AbstractType
{
    /**
     * @var VolumeUnitRepository
     */
    private $itemRepository;

    public function __construct(ItemRepository $itemRepository)
    {
        $this->itemRepository = $itemRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $itemNames = array_map(static function (Item $item) {
            return (string) $item;
        }, $this->itemRepository->findBy([], ['name' => 'ASC']));

        $builder
            ->add('itemName', TextType::class, [
                'attr' => [
                    'data-item-names' => json_encode($itemNames),
                ],
//                'choices' => $itemChoices,
//                'allow_add' => true,
//                'empty_data' => null,
//                'placeholder' => 'xxx',
            ])
            ->add('volumeAmount')
            ->add('volumeUnit', EntityType::class, [
                'class' => VolumeUnit::class,
            ])
            ->add('weightAmount')
            ->add('weightUnit', EntityType::class, [
                'class' => WeightUnit::class,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Measurement::class,
        ]);
    }
}
