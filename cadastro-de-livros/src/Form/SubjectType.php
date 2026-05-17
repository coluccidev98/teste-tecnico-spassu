<?php

namespace App\Form;

use App\Entity\Subject;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class SubjectType extends AbstractType {
  public function buildForm(FormBuilderInterface $builder, array $options): void {
    $builder->add('description', TextType::class, [
      'label' => 'Descrição do Assunto',
      'attr' => [
        'class' => 'form-control',
        'placeholder' => 'Ex: Romance, Ficção, Terror...',
      ],
      'constraints' => [
        new Assert\NotBlank(message: 'A descrição não pode estar em branco.'),
        new Assert\Length(
          max: 20,
          maxMessage: 'A descrição não pode ter mais de {{ limit }} caracteres.'
        ),
      ],
    ]);
  }

  public function configureOptions(OptionsResolver $resolver): void {
    $resolver->setDefaults(['data_class' => Subject::class]);
  }
}