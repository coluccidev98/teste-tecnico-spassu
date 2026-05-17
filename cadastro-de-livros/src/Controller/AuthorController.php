<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/author', name: 'authors_')]
class AuthorController extends AbstractController {
  public function __construct(private readonly EntityManagerInterface $entityManager) {}

  #[Route('/', name: 'index', methods: ['GET'])]
  public function index(): Response {
    $authors = $this->entityManager->getRepository(Author::class)->findAll();

    return $this->render('pages/author/index.html.twig', [
      'authors' => $authors,
    ]);
  }

  #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
  public function new(Request $request): Response {
    $author = new Author();

    $form = $this->createForm(
      AuthorType::class,
      $author
    );

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
      $this->entityManager->persist($author);
      $this->entityManager->flush();
      $this->addFlash(
        'success',
        'Autor cadastrado com sucesso!'
      );

      return $this->redirectToRoute('authors_index');
    }

    return $this->render(
      'pages/author/new.html.twig',
      ['form' => $form->createView()],
      new Response(
        null,
        $form->isSubmitted() ? 422 : 200
      )
    );
  }

  #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
  public function edit(Author $author, Request $request): Response {
    $form = $this->createForm(
      AuthorType::class,
      $author
    );

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
      $this->entityManager->flush();

      $this->addFlash(
        'success',
        'Autor atualizado com sucesso!'
      );

      return $this->redirectToRoute('authors_index');
    }

    return $this->render(
      'pages/author/edit.html.twig',
      [
        'form' => $form->createView(),
        'author' => $author,
      ],
      new Response(
        null,
        $form->isSubmitted() ? 422 : 200
      )
    );
  }

  #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
  public function delete(Author $author, Request $request): Response {
    if ($this->isCsrfTokenValid('delete' . $author->getId(), $request->request->get('_token'))) {
      if ($author->getBooks()->count() > 0) {
        $this->addFlash(
          'danger',
          'Não é possível excluir este autor pois existem livros vinculados a ele.'
        );

        return $this->redirectToRoute('authors_index');
      }

      $this->entityManager->remove($author);

      $this->entityManager->flush();

      $this->addFlash(
        'success',
        'Autor excluído com sucesso!'
      );
    }

    return $this->redirectToRoute('authors_index');
  }
}