<?php

namespace App\Form;

use App\Entity\Interets;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;

class MailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('adresseEmail', TextType::class, [
                "constraints" => [
                    new NotBlank(["message" => "L’adresse email est obligatoire."]),
                    new NotNull(["message" => "L’adresse email est obligatoire."]),
                    new Email([
                        "message" => "L’adresse email '{{ value }}' n’est pas valide."
                    ])
                ],
                "attr" => [
                    'class' => 'form-control',
                    'readonly' => true,
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])
            ->add('newAdresseEmail', TextType::class, [
                'mapped' => false,
                "constraints" => [
                    new NotBlank(["message" => "L’adresse email est obligatoire."]),
                    new NotNull(["message" => "L’adresse email est obligatoire."]),
                    new Email([
                        "message" => "L’adresse email '{{ value }}' n’est pas valide."
                    ])
                ],
                "attr" => [
                    'class' => 'form-control',
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])
            ->add('Modifier', SubmitType::class, [
                "attr" => [
                    'class' => 'form-control btn form-control btn-outline-primary mt-3',
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
