<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'books_')]
class HomeController extends AbstractController {
  public function __construct(private readonly EntityManagerInterface $entityManager) {}

  #[Route('', name: 'index', methods: ['GET'])]
  public function index(): Response {
    $books = $this->entityManager->getRepository(Book::class)->findAll();

    return $this->render('pages/book/index.html.twig', [
      'books' => $books,
    ]);
  }

  #[Route('/book/new', name: 'new', methods: ['GET', 'POST'])]
  public function new(Request $request): Response {
    $book = new Book();

    $form = $this->createForm(
      BookType::class,
      $book
    );

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
      $this->entityManager->persist($book);
      $this->entityManager->flush();
      
      $this->addFlash(
          'success',
          'Livro cadastrado com sucesso!'
      );

      return $this->redirectToRoute('books_index');
    }

    return $this->render(
      'pages/book/new.html.twig',
      ['form' => $form->createView()],
      new Response(
        null,
        $form->isSubmitted() ? 422 : 200
      )
    );
  }

  #[Route('/book/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
  public function edit(Book $book, Request $request): Response {

    $form = $this->createForm(
      BookType::class,
      $book
    );

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

      $this->entityManager->flush();

      $this->addFlash(
        'success',
        'Livro atualizado com sucesso!'
      );

      return $this->redirectToRoute('books_index');
    }

    return $this->render(
      'pages/book/edit.html.twig',
      [
        'form' => $form->createView(),
        'book' => $book,
      ],
      new Response(
        null,
        $form->isSubmitted() ? 422 : 200
      )
    );
  }

  #[Route('/book/{id}/delete', name: 'delete', methods: ['POST'])]
  public function delete(Book $book, Request $request): Response {

    if ($this->isCsrfTokenValid('delete' . $book->getId(), $request->request->get('_token'))) {
      try {
        $this->entityManager->remove($book);
        $this->entityManager->flush();
        $this->addFlash(
          'success',
          'Livro excluído com sucesso!'
        );
      } catch (ForeignKeyConstraintViolationException $e) {
        $this->addFlash(
          'danger',
          'Não foi possível excluir este livro.'
        );
      }
    }

    return $this->redirectToRoute('books_index');
  }
}