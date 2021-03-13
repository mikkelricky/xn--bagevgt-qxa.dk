<?php

namespace App\Form;

use App\Entity\Measurement;
use App\Entity\VolumeUnit;
use App\Entity\WeightUnit;
use App\Repository\VolumeUnitRepository;
use App\Repository\WeightUnitRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MeasurementType extends AbstractType
{
    /**
     * @var VolumeUnitRepository
     */
    private $volumeUnitRepository;

    /**
     * @var WeightUnitRepository
     */
    private $weightUnitRepository;

    public function __construct(VolumeUnitRepository $volumeUnitRepository, WeightUnitRepository $weightUnitRepository)
    {
        $this->volumeUnitRepository = $volumeUnitRepository;
        $this->weightUnitRepository = $weightUnitRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $volumeUnitChoices = [];
        foreach ($this->volumeUnitRepository->findAll() as $volumeUnit) {
            $volumeUnitChoices[$volumeUnit->getName()] = $volumeUnit->getName();
        }

        $weightUnitChoices = [];
        foreach ($this->weightUnitRepository->findAll() as $weightUnit) {
            $weightUnitChoices[$weightUnit->getName()] = $weightUnit->getName();
        }

        $builder
            ->add('itemName')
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
