<?php

namespace App\Controller;

use App\Entity\Measurement;
use App\Form\MeasurementType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/measurement")
 */
class MeasurementController extends AbstractController
{
    /**
     * @Route("/new", name="measurement_new", methods={"GET","POST"})
     */
    public function new(Request $request): Response
    {
        $measurement = new Measurement();
        $form = $this->createForm(MeasurementType::class, $measurement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($measurement);
            $entityManager->flush();

            return $this->redirectToRoute('measurement_new');
        }

        return $this->render('measurement/new.html.twig', [
            'measurement' => $measurement,
            'form' => $form->createView(),
        ]);
    }
}
