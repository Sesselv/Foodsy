<?php

namespace App\Controller;
use App\Repository\RecetteRepository;
use App\Form\ArticleFormType;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use App\Entity\Recette;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;



final class HomeController extends AbstractController
{
#[Route('', name: 'home')]
    public function index(
        RecetteRepository $recetteRepository,
        EntityManagerInterface $entityManager,
        Request $request
    ): Response {
       
        $recettes = $recetteRepository->findAll();

        // Création de recette
        $recette = new Recette();
        $form = $this->createForm(ArticleFormType::class, $recette);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($recette);
            $entityManager->flush();
        }

        return $this->render('home/index.html.twig', [
            'recettes' => $recettes,
            'form' => $form->createView(),
        ]);
    }

  

    // #[Route('', name: 'app_home')]
    // public function home(UrlGeneratorInterface $urlGenerator): Response
    // {
    //     if ($this->getUser()) {
    //         // Si l'utilisateur est connecté, on redirige vers app_home
    //         return new RedirectResponse($urlGenerator->generate('home_article'));
    //     } else {
    //         // Si l'utilisateur n'est pas connecté, on redirige vers app_login
    //         return new RedirectResponse($urlGenerator->generate('app_login'));
    //     }
    // }

    #[Route('/desc', name: 'home_desc')]
    public function Desc(EntityManagerInterface $entityManager, Request $request)
    {
        // Récupération des recettes
        $repository = $entityManager->getRepository(Recette::class);
        $recettes = $repository->findBy([], ['created_at' => 'DESC']);
    
        // Création de formulaire (même si ce n'est pas nécessaire ici, cela résout l'erreur)
        $recette = new Recette();
        $form = $this->createForm(ArticleFormType::class, $recette);
        $form->handleRequest($request);
    
        return $this->render('home/index.html.twig', [
            'recettes' => $recettes,
            'form' => $form->createView(),  // Ajoute ceci pour que la variable 'form' existe
        ]);
    }

    #[Route('/asc', name: 'home_asc')]
    public function Asc(EntityManagerInterface $entityManager, Request $request)
    {
        // Récupération des recettes
        $repository = $entityManager->getRepository(Recette::class);
        $recettes = $repository->findBy([], ['created_at' => 'ASC']);
    
        // Création de formulaire (même si ce n'est pas nécessaire ici, cela résout l'erreur)
        $recette = new Recette();
        $form = $this->createForm(ArticleFormType::class, $recette);
        $form->handleRequest($request);
    
        return $this->render('home/index.html.twig', [
            'recettes' => $recettes,
            'form' => $form->createView(),  // Ajoute ceci pour que la variable 'form' existe
        ]);
    }



    
}