<?php

namespace App\Controller\Admin;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/book')]
final class BookController extends AbstractController
{
    #[Route('', name: 'app_book_index', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function index(BookRepository $repository): Response
    {
        $books = $repository->findAll();
        return $this->render('admin/book/index.html.twig', [
            'controller_name' => 'BookController',
            'books' => $books,
        ]);
    }

    #[IsGranted('IS_AUTHENTICATED')]
    #[Route('/new', name: 'app_admin_book_new')]
    #[Route('/{id}/edit', name: 'app_admin_book_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function new(?Book $book, Request $request, EntityManagerInterface $manager): Response
    {
        // Si nous avons un objet book, nous sommes sur la page d'édition
        if ($book) {
            $this->denyAccessUnlessGranted('book.is_creator', $book);
        }

        $book ??= new Book();
        $form = $this->createForm(BookType::class, $book);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $book->setCreatedBy($this->getUser());

            $manager->persist($book);
            $manager->flush();

            return $this->redirectToRoute('app_book_index', ['id' => $book->getId()]);
        }

        return $this->render('admin/book/new.html.twig', [
            'controller_name' => 'BookController',
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_book_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Book $book): Response {
        return $this->render('admin/book/show.html.twig', [
            'book' => $book
        ]);
    }
}
