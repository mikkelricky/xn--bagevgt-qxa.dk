<?php

namespace App\Controller;

use App\Entity\Measurement;
use App\Form\MeasurementType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @Route("/measurement")
 */
class MeasurementController extends AbstractController
{
    /**
     * @Route("/new", name="measurement_new", methods={"GET","POST"})
     */
    public function new(Request $request, TranslatorInterface $translator): Response
    {
        $measurement = new Measurement();
        $form = $this->createForm(MeasurementType::class, $measurement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($measurement);
            $entityManager->flush();

            $item = $measurement->getItem();
            $this->addFlash('success', $translator->trans('Measurement for %item created', ['%item' => $item->getName()]));

            return $this->redirectToRoute('convert', ['item' => $item->getName()]);
        }

        return $this->render('measurement/new.html.twig', [
            'measurement' => $measurement,
            'form' => $form->createView(),
        ]);
    }
}
