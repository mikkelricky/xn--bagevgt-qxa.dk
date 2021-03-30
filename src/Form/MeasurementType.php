<?php

namespace App\Form;

use App\Entity\Item;
use App\Entity\MassUnit;
use App\Entity\Measurement;
use App\Entity\VolumeUnit;
use App\Repository\ItemRepository;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

class MeasurementType extends AbstractType
{
    private ItemRepository $itemRepository;

    private TranslatorInterface $translator;

    public function __construct(ItemRepository $itemRepository, TranslatorInterface $translator)
    {
        $this->itemRepository = $itemRepository;
        $this->translator = $translator;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $itemNames = array_map(static function (Item $item) {
            return (string) $item;
        }, $this->itemRepository->findBy([], ['name' => 'ASC']));

        $builder
            ->add('volumeAmount', NumberType::class, [
                'html5' => true,
                'attr' => [
                    'placeholder' => $this->translator->trans('Amount'),
                ],
            ])
            ->add('volumeUnit', EntityType::class, [
                'class' => VolumeUnit::class,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('u')->orderBy('u.factor', Criteria::ASC);
                },
            ])
            ->add('itemName', TextType::class, [
                'attr' => [
                    'data-item-names' => json_encode($itemNames),
                    'placeholder' => $this->translator->trans('Item, e.g. milk or water'),
                    'autocomplete' => 'off',
                ],
            ])
            ->add('massAmount', NumberType::class, [
                'html5' => true,
                'attr' => [
                    'placeholder' => $this->translator->trans('Amount'),
                ],
            ])
            ->add('massUnit', EntityType::class, [
                'class' => MassUnit::class,
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('u')->orderBy('u.factor', Criteria::ASC);
                },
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
