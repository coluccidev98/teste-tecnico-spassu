<?php

namespace App\Form;

use App\Entity\Author;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class AuthorType extends AbstractType {
  public function buildForm(FormBuilderInterface $builder, array $options): void {
    $builder->add('name', TextType::class, [
      'label' => 'Nome do Autor',
      'attr' => [
        'class' => 'form-control',
        'placeholder' => 'Ex: Bram Stoker',
      ],
      'constraints' => [
        new Assert\NotBlank(message: 'O nome do autor não pode estar em branco.'),
        new Assert\Length(
          max: 40,
          maxMessage: 'O nome do autor não pode ter mais de {{ limit }} caracteres.'
        ),
      ],
    ]);
  }

  public function configureOptions(OptionsResolver $resolver): void {
    $resolver->setDefaults(['data_class' => Author::class]);
  }
}