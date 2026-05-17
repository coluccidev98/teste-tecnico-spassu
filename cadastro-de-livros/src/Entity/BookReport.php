<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(readOnly: true)]
#[ORM\Table(name: 'vw_report_books_by_author')]
class BookByAuthorReport
{
  #[ORM\Id]
  #[ORM\Column(name: 'bookId', type: 'integer')]
  private int $bookId;

  #[ORM\Column(name: 'bookTitle', type: 'string')]
  private string $bookTitle;

  #[ORM\Column(name: 'bookPublisher', type: 'string', nullable: true)]
  private ?string $bookPublisher = null;

  #[ORM\Column(name: 'bookEdition', type: 'integer', nullable: true)]
  private ?int $bookEdition = null;

  #[ORM\Column(name: 'bookPublicationYear', type: 'string', nullable: true)]
  private ?string $bookPublicationYear = null;

  #[ORM\Column(name: 'bookPrice', type: 'string', nullable: true)]
  private ?string $bookPrice = null;

  #[ORM\Column(name: 'authors', type: 'string', nullable: true)]
  private ?string $authors = null;

  #[ORM\Column(name: 'subjects', type: 'string', nullable: true)]
  private ?string $subjects = null;

  public function getBookId(): int { return $this->bookId; }

  public function getBookTitle(): string { return $this->bookTitle; }

  public function getBookPublisher(): ?string { return $this->bookPublisher; }

  public function getBookEdition(): ?int { return $this->bookEdition; }

  public function getBookPublicationYear(): ?string { return $this->bookPublicationYear; }

  public function getBookPrice(): ?string { return $this->bookPrice; }

  public function getAuthors(): ?string { return $this->authors; }

  public function getSubjects(): ?string { return $this->subjects; }
}