<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BookController extends AbstractController
{
    #[Route('/book/add', name: 'book_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        // published default true in entity, ensure it's set
        $book->setPublished(true);

    $form = $this->createForm(BookType::class, $book, ['show_published' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Ensure a newly added book is marked published (business requirement)
            $book->setPublished(true);

            $author = $book->getAuthor();
            if ($author) {
                $author->incrementNbBooks(1);
                $em->persist($author);
            }

            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Book added successfully.');

            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/books', name: 'book_list')]
    public function index(BookRepository $bookRepository): Response
    {
        $publishedBooks = $bookRepository->findBy(['published' => true]);
        $unpublishedBooks = $bookRepository->findBy(['published' => false]);

        $publishedCount = count($publishedBooks);
        $unpublishedCount = count($unpublishedBooks);

        return $this->render('book/index.html.twig', [
            'books' => $publishedBooks,
            'publishedCount' => $publishedCount,
            'unpublishedCount' => $unpublishedCount,
        ]);
    }

    #[Route('/book/{id}/edit', name: 'book_edit')]
    public function edit(Book $book, Request $request, EntityManagerInterface $em): Response
    {
        $originalAuthor = $book->getAuthor();

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newAuthor = $book->getAuthor();

            if ($originalAuthor && $originalAuthor !== $newAuthor) {
                $originalAuthor->setNbBooks(max(0, ($originalAuthor->getNbBooks() ?? 1) - 1));
                $em->persist($originalAuthor);
            }

            if ($newAuthor && $originalAuthor !== $newAuthor) {
                $newAuthor->incrementNbBooks(1);
                $em->persist($newAuthor);
            }

            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Book updated successfully.');

            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/edit.html.twig', [
            'form' => $form->createView(),
            'book' => $book,
        ]);
    }

    #[Route('/book/{id}/delete', name: 'book_delete')]
    public function delete(Book $book, EntityManagerInterface $em): Response
    {
        $author = $book->getAuthor();
        if ($author) {
            $author->setNbBooks(max(0, ($author->getNbBooks() ?? 1) - 1));
            $em->persist($author);
        }

        $em->remove($book);
        $em->flush();

        $this->addFlash('success', 'Book deleted successfully.');

        return $this->redirectToRoute('book_list');
    }

    #[Route('/authors/cleanup', name: 'authors_cleanup')]
    public function cleanupAuthors(EntityManagerInterface $em): Response
    {
        $repo = $em->getRepository(\App\Entity\Author::class);
        $authors = $repo->findBy([]);

        $deleted = 0;
        foreach ($authors as $author) {
            if (($author->getNbBooks() ?? 0) === 0) {
                $em->remove($author);
                $deleted++;
            }
        }

        $em->flush();

        $this->addFlash('success', sprintf('Deleted %d authors with zero books.', $deleted));

        return $this->redirectToRoute('book_list');
    }
}
