<?php

namespace App\Controller;

use App\Entity\Subject;
use App\Form\SubjectType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/subject', name: 'subjects_')]
class SubjectController extends AbstractController {
  public function __construct(private readonly EntityManagerInterface $entityManager) {}

  #[Route('/', name: 'index', methods: ['GET'])]
  public function index(): Response {
    $subjects = $this->entityManager->getRepository(Subject::class)->findAll();

    return $this->render('pages/subject/index.html.twig', [
      'subjects' => $subjects,
    ]);
  }

  #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
  public function new(Request $request): Response {
    $subject = new Subject();

    $form = $this->createForm(
      SubjectType::class,
      $subject
    );

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
      $this->entityManager->persist($subject);

      $this->entityManager->flush();

      $this->addFlash(
        'success',
        'Assunto cadastrado com sucesso!'
      );

      return $this->redirectToRoute('subjects_index');
    }

    return $this->render(
      'pages/subject/new.html.twig',
      [
        'form' => $form->createView(),
      ],
      new Response(
        null,
        $form->isSubmitted() ? 422 : 200
      )
    );
  }

  #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
  public function edit(Subject $subject, Request $request): Response {
    $form = $this->createForm(
      SubjectType::class,
      $subject
    );

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
      $this->entityManager->flush();

      $this->addFlash(
        'success',
        'Assunto atualizado com sucesso!'
      );

      return $this->redirectToRoute('subjects_index');
    }

    return $this->render(
      'pages/subject/edit.html.twig',
      [
        'form' => $form->createView(),
        'subject' => $subject,
      ],
      new Response(
        null,
        $form->isSubmitted() ? 422 : 200
      )
    );
  }

  #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
  public function delete(Subject $subject, Request $request): Response {
    if ($this->isCsrfTokenValid('delete' . $subject->getId(), $request->request->get('_token'))) {

      if ($subject->getBooks()->count() > 0) {
        $this->addFlash(
          'danger',
          'Não é possível excluir este assunto pois existem livros vinculados a ele.'
        );

        return $this->redirectToRoute('subjects_index');
      }

      $this->entityManager->remove($subject);

      $this->entityManager->flush();

      $this->addFlash(
        'success',
        'Assunto excluído com sucesso!'
      );
    }

    return $this->redirectToRoute('subjects_index');
  }
}