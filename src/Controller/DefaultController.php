<?php

namespace App\Controller;

use App\Repository\ItemRepository;
use App\Repository\VolumeUnitRepository;
use App\Repository\WeightUnitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

class DefaultController extends AbstractController
{
    /**
     * @Route("/", name="default")
     */
    public function index(): Response
    {
        return $this->render('default/index.html.twig');
    }

    /**
     * @Route("/convert", name="convert")
     */
    public function convert(ItemRepository $itemRepository, WeightUnitRepository $weightUnitRepository, VolumeUnitRepository $volumeUnitRepository, SerializerInterface $serializer): Response
    {
        $options = [
            'items' => $itemRepository->findAll(),
            'weight_units' => $weightUnitRepository->findAll(),
            'volume_units' => $volumeUnitRepository->findAll(),
        ];
        $options = json_decode($serializer->serialize($options, 'json', ['groups' => ['item']]), true);

        return $this->render('default/convert.html.twig', [
            'options' => $options,
        ]);
    }

    /**
     * @Route("/report", name="report")
     */
    public function report(ItemRepository $itemRepository): Response
    {
        return $this->render('default/report.html.twig');
    }

    /**
     * @Route("/translate", name="translate")
     */
    public function translate(ItemRepository $itemRepository): Response
    {
        return $this->render('default/translate.html.twig');
    }
}
