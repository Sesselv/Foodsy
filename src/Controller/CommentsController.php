<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Comments;
use App\Form\CommentFormType; // Ensure this path matches the actual location of your CommentFormType class
use Doctrine\ORM\EntityManagerInterface;

final class CommentsController extends AbstractController
{
    #[Route('/comments', name: 'app_comments')]
    public function index(): Response
    {
        return $this->render('comments/index.html.twig', [
            'controller_name' => 'CommentsController',
        ]);
    }

    // #[Route('/add_comments', name: 'add_comments')]

    // public function add(
    //     EntityManagerInterface $entityManager,
    //     Request $request
    // ): Response {

    //     $comments = new Comments();

    //     $form = $this->createForm(CommentFormType::class, $comments); // Ensure CommentFormType exists in the specified namespace
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {
    //         $entityManager->persist($comments);
    //         $entityManager->flush();
    //     }
    //     return $this->render('recette/showRecette.html.twig', [
    //         'controller_name' => 'CommentController',
    //         'form' => $form->createView(),
    //     ]);
    // }

}
