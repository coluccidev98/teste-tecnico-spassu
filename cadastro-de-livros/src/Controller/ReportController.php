<?php

namespace App\Controller;

use App\Entity\BookByAuthorReport;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/report', name: 'report_')]
class ReportController extends AbstractController {
  public function __construct(private readonly EntityManagerInterface $entityManager) {}

  #[Route('', name: 'index', methods: ['GET'])]
  public function index(): Response {
    $report = $this->entityManager->getRepository(BookByAuthorReport::class)->findAll();

    return $this->render('pages/report/index.html.twig', [
      'report' => $report
    ]);
  }
}