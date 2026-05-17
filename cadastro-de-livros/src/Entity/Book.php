<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'Livro')]
class Book {
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column(name: 'CodI', type: 'integer')]
  private ?int $id = null;

  #[ORM\Column(name: 'Titulo', type: 'string', length: 40)]
  private ?string $title = null;

  #[ORM\Column(name: 'Editora', type: 'string', length: 40, nullable: true)]
  private ?string $publisher = null;

  #[ORM\Column(name: 'Edicao', type: 'integer', nullable: true)]
  private ?int $edition = null;

  #[ORM\Column(name: 'AnoPublicacao', type: 'string', length: 4, nullable: true)]
  private ?string $publicationYear = null;

  #[ORM\Column(name: 'Valor', type: 'decimal', precision: 10, scale: 2, nullable: true)]
  private ?string $price = null;

  #[ORM\ManyToMany(targetEntity: Author::class, inversedBy: 'books')]
  #[ORM\JoinTable(name: 'Livro_Autor')]
  #[ORM\JoinColumn(name: 'Livro_CodI', referencedColumnName: 'CodI')]
  #[ORM\InverseJoinColumn(name: 'Autor_CodAu', referencedColumnName: 'CodAu')]
  private Collection $authors;

  #[ORM\ManyToMany(targetEntity: Subject::class, inversedBy: 'books')]
  #[ORM\JoinTable(name: 'Livro_Assunto')]
  #[ORM\JoinColumn(name: 'Livro_CodI', referencedColumnName: 'CodI')]
  #[ORM\InverseJoinColumn(name: 'Assunto_codAs', referencedColumnName: 'codAs')]
  private Collection $subjects;

  public function __construct() {
    $this->authors = new ArrayCollection();
    $this->subjects = new ArrayCollection();
  }

  public function getId(): ?int { return $this->id; }

  public function getTitle(): ?string { return $this->title; }

  public function setTitle(string $title): self {
    $this->title = $title;
    return $this;
  }

  public function getPublisher(): ?string { return $this->publisher; }

  public function setPublisher(?string $publisher): self {
    $this->publisher = $publisher;
    return $this;
  }

  public function getEdition(): ?int { return $this->edition; }

  public function setEdition(?int $edition): self {
    $this->edition = $edition;
    return $this;
  }

  public function getPublicationYear(): ?string { return $this->publicationYear; }

  public function setPublicationYear(?string $publicationYear): self {
    $this->publicationYear = $publicationYear;
    return $this;
  }

  public function getPrice(): ?string { return $this->price; }

  public function setPrice(?string $price): self {
    $this->price = $price;
    return $this;
  }

  /**
   * @return Collection<int, Author>
   */
  public function getAuthors(): Collection { return $this->authors; }

  public function addAuthor(Author $author): self {
    if (!$this->authors->contains($author)) {
      $this->authors->add($author);
    }
    return $this;
  }

  public function removeAuthor(Author $author): self {
    $this->authors->removeElement($author);
    return $this;
  }

  /**
   * @return Collection<int, Subject>
   */
  public function getSubjects(): Collection {
    return $this->subjects;
  }

  public function addSubject(Subject $subject): self {
    if (!$this->subjects->contains($subject)) {
      $this->subjects->add($subject);
    }
    return $this;
  }

  public function removeSubject(Subject $subject): self {
    $this->subjects->removeElement($subject);
    return $this;
  }

  public function __toString(): string {
    return (string) $this->title;
  }
}
