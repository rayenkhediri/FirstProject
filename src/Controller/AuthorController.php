<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;

class AuthorController extends AbstractController
{
    #[Route('/authors', name: 'app_author_list')]
    public function listAuthors(AuthorRepository $authRepo ): Response
    {
        $authors = $authRepo->findAll();

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }

    #[Route('/authors/add', name: 'app_author_add')]
    public function addAuthor(Request $request, ManagerRegistry $entityManager): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->getManager()->persist($author);
            $entityManager->getManager()->flush();

            $this->addFlash('success', 'Author added successfully!');
            return $this->redirectToRoute('app_author_list');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/author/update/{id}', name: 'app_author_edit')]
    public function updateAuthor(Request $request, EntityManagerInterface $entityManager,Author $author
    ,AuthorRepository $authRepo): Response
    {
       
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Author updated successfully!');
            return $this->redirectToRoute('app_author_list');
        }

        return $this->render('author/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/author/delete/{id}', name: 'app_author_delete')]
    public function deleteAuthor(ManagerRegistry $entityManager, AuthorRepository $authRepo,int $id): Response
    {
        $author = $authRepo->find($id);

        if (!$author) {
            throw $this->createNotFoundException('Author not found');
        }

        $entityManager->getManager()->remove($author);
        $entityManager->getManager()->flush();

        $this->addFlash('success', 'Author deleted successfully!');
        return $this->redirectToRoute('app_author_list');
    }
}
