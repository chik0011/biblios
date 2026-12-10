<?php

namespace App\Controller\Admin;

use App\Entity\Author;
use App\Form\AuthorType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/author')]
final class AuthorController extends AbstractController
{
    #[IsGranted('IS_AUTHENTICATED')]
    #[Route('', name: 'app_admin_author_index')]
    public function index(AuthorRepository $repository, Request $request): Response
    {
        $dates = array();

        $start = \DateTimeImmutable::createFromFormat('!d-m-Y', (string) $request->query->get('start'));
        if ($start !== false) {
            $dates['start'] = $start;
        }

        $end = \DateTimeImmutable::createFromFormat('!d-m-Y', (string) $request->query->get('end'));
        if ($end !== false) {
            $dates['end'] = $end;
        }

        $authors = $repository->findByDateOfBirth($dates);

        return $this->render('admin/author/index.html.twig', [
            'controller_name' => 'AuthorController',
            'authors' => $authors,
        ]);
    }


    #[Route('/new', name: 'app_admin_author_new', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_admin_author_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function new(?Author $author, Request $request, EntityManagerInterface $manager) : Response {

        $this->denyAccessUnlessGranted(
            $author === null ? 'ROLE_AJOUT_DE_LIVRE' : 'ROLE_EDITION_DE_LIVRE'
        );

        // Création du formulaire
        $author ??= new Author();
        $form = $this->createForm(AuthorType::class, $author);

        // Validation formulaire
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $manager->persist($author);
            $manager->flush();

            return $this->redirectToRoute('app_admin_author_show', ['id' => $author->getId()]);
        }

        return $this->render('admin/author/new.html.twig', [
            'controller_name' => 'AuthorController',
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_author_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(?Author $author): Response {
        return $this->render('admin/author/show.html.twig', [
            'author' => $author
        ]);
    }
}
