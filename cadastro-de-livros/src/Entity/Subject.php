<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'Assunto')]
class Subject{
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column(name: 'codAs', type: 'integer')]
  private ?int $id = null;

  #[ORM\Column(name: 'Descricao', type: 'string', length: 20)]
  private ?string $description = null;

  #[ORM\ManyToMany(targetEntity: Book::class, mappedBy: 'subjects')]
  private Collection $books;

  public function __construct() { $this->books = new ArrayCollection(); }

  public function getId(): ?int { return $this->id; }

  public function getDescription(): ?string { return $this->description; }

  public function setDescription(string $description): self {
    $this->description = $description;
    return $this;
  }

  /**
   * @return Collection<int, Book>
   */
  public function getBooks(): Collection { return $this->books; }

  public function addBook(Book $book): self {
    if (!$this->books->contains($book)) {
      $this->books->add($book);
      $book->addSubject($this);
    }
    return $this;
  }

  public function removeBook(Book $book): self {
    if ($this->books->removeElement($book)) {
      $book->removeSubject($this);
    }
    return $this;
  }

  public function __toString(): string {
    return (string) $this->description;
  }
}
