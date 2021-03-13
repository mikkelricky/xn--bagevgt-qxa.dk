<?php

namespace App\Controller;

use App\Repository\ItemRepository;
use App\Repository\VolumeUnitRepository;
use App\Repository\WeightUnitRepository;
use Doctrine\Common\Collections\Criteria;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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
        return $this->redirectToRoute('convert');
    }

    /**
     * @Route("/convert", name="convert")
     */
    public function convert(Request $request, ItemRepository $itemRepository, WeightUnitRepository $weightUnitRepository, VolumeUnitRepository $volumeUnitRepository, SerializerInterface $serializer): Response
    {
        $options = [
            'items' => $itemRepository->findBy([], ['name' => Criteria::ASC]),
            'selected_item' => $request->get('item'),
            'volume_units' => $volumeUnitRepository->findBy([], ['factor' => Criteria::ASC]),
            'weight_units' => $weightUnitRepository->findBy([], ['factor' => Criteria::ASC]),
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
        return $this->redirectToRoute('measurement_new');
    }

    /**
     * @Route("/translate", name="translate")
     */
    public function translate(ItemRepository $itemRepository): Response
    {
        return $this->render('default/translate.html.twig');
    }
}
