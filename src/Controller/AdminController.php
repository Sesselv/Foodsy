<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\ArticleFormType;
use App\Repository\RecetteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

#[Route('/admin')]
final class AdminController extends AbstractController
{
    #[Route('', name: 'app_adminRecettes')]

    public function adminIndex(
        RecetteRepository $recetteRepository
    ): Response {
        $recettes = $recetteRepository->findAll();

        return $this->render('admin/recettes.html.twig', [
            'recettes' => $recettes,
        ]);
    }


    #[Route('/recette_edit/{id}', name: 'recette_edit')]

    public function editRecette($id, EntityManagerInterface $entityManager, RecetteRepository $recetteRepository, Request $request): Response
    {

        $recette = $recetteRepository->find($id);

        $form = $this->createForm(ArticleFormType::class, $recette);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($recette);
            $entityManager->flush();
        }

        return $this->render('admin/edit.html.twig', [
            'controller_name' => 'ProduitsController',
            'form' => $form->createView(),
        ]);

    }

    #[Route('/recette_remove/{id}', name: 'recette_remove')]
    public function remove($id, EntityManagerInterface $entityManager, RecetteRepository $recetteRepository): Response
    {

        $recette = $recetteRepository->find($id);
        $entityManager->remove($recette);
        $entityManager->flush();

        return $this->redirectToRoute('app_adminRecettes');


    }
}