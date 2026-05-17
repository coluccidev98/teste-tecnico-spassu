<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Subject;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class BookType extends AbstractType {
  public function buildForm(FormBuilderInterface $builder, array $options): void {

    $builder
      ->add('title', TextType::class, [
          'label' => 'Título',
          'attr' => [
            'class' => 'form-control',
            'placeholder' => 'Ex: Drácula',
          ],
          'constraints' => [
            new Assert\NotBlank(
              message: 'O título não pode estar em branco.'
            ),
            new Assert\Length(
              max: 40,
              maxMessage: 'O título não pode ter mais de {{ limit }} caracteres.'
            ),
          ],
      ])
      ->add('publisher', TextType::class, [
          'label' => 'Editora',
          'required' => false,
          'attr' => [
            'class' => 'form-control',
            'placeholder' => 'Ex: Companhia das Letras',
          ],
          'constraints' => [
            new Assert\Length(
              max: 40,
              maxMessage: 'A editora não pode ter mais de {{ limit }} caracteres.'
            ),
          ],
      ])
      ->add('edition', IntegerType::class, [
          'label' => 'Edição',
          'required' => false,
          'attr' => [
            'class' => 'form-control',
            'placeholder' => 'Ex: 1',
            'min' => 1,
          ],
          'constraints' => [
            new Assert\Positive(
              message: 'A edição deve ser maior que zero.'
            ),
          ],
      ])
      ->add('publicationYear', IntegerType::class, [
          'label' => 'Ano de Publicação',
          'required' => false,
          'attr' => [
            'class' => 'form-control',
            'placeholder' => 'Ex: 1897',
            'min' => 100,
            'max' => 2026,
          ],
          'constraints' => [
            new Assert\Range(
              min: 100,
              max: 2026,
              notInRangeMessage: 'Informe um ano válido.'
            ),
          ],
      ])
      ->add('price', MoneyType::class, [
          'label' => 'Valor',
          'required' => false,
          'currency' => 'BRL',
          'attr' => [
            'class' => 'form-control',
            'placeholder' => '0,00',
          ],
          'constraints' => [
            new Assert\PositiveOrZero(message: 'O valor deve ser positivo.'),
          ],
      ])
      ->add('authors', EntityType::class, [
          'class' => Author::class,
          'choice_label' => 'name',
          'label' => 'Autores',
          'multiple' => true,
          'expanded' => false,
          'attr' => [
            'class' => 'form-select',
          ],
          'constraints' => [
            new Assert\Count(
              min: 1,
              minMessage: 'Selecione ao menos um autor.'
            ),
          ],
      ])
      ->add('subjects', EntityType::class, [
          'class' => Subject::class,
          'choice_label' => 'description',
          'label' => 'Assuntos',
          'multiple' => true,
          'expanded' => false,
          'attr' => [
            'class' => 'form-select',
          ],
          'constraints' => [
            new Assert\Count(
              min: 1,
              minMessage: 'Selecione ao menos um assunto.'
            ),
          ],
      ]);
  }

  public function configureOptions(OptionsResolver $resolver): void {
    $resolver->setDefaults(['data_class' => Book::class]);
  }
}