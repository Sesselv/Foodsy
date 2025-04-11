<?php

namespace App\Controller;

use App\Form\ArticleFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecetteRepository;
use App\Form\RecetteType;
use App\Form\CommentFormType;
use App\Entity\Recette;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Comments;


class RecetteController extends AbstractController
{
    #[Route('/show/{id}', name: 'recette_show')]
    public function show(
        $id,
        RecetteRepository $recetteRepository,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $recette = $recetteRepository->find($id);

        // Création du commentaire et du formulaire
        $comment = new Comments();
        $form = $this->createForm(CommentFormType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $comment->setRecette($recette);
            $comment->setUser($this->getUser());
            $em->persist($comment);
            $em->flush();


            return $this->redirectToRoute('recette_show', ['id' => $recette->getId()]);
        }

        return $this->render('recette/showRecette.html.twig', [
            'recette' => $recette,
            'form' => $form->createView(),
        ]);
    }


}


