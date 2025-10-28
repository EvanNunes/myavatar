<?php

namespace App\Form;

use App\Entity\Interets;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\PasswordType as SymfonyPasswordType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Regex;


class PasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('password', SymfonyPasswordType::class, [
                'mapped' => false,
                "attr" => [
                    'class' => 'form-control',
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])
            ->add('newPassword', SymfonyPasswordType::class, [
                'mapped' => false,
                "constraints" => [
                    new NotBlank(["message" => "Le mot de passe est obligatoire."]),
                    new NotNull(["message" => "Le mot de passe est obligatoire."]),
                    new Length(
                        min: 8,
                        max: 30,
                        minMessage: "Le mot de passe doit contenir au moins {{ limit }} caractères.",
                        maxMessage: "Le mot de passe doit contenir au maximum {{ limit }} caractères."
                    ),
                    new Regex([
                        "pattern" => "#^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d\w\W]{8,30}$#",
                        "message" => "Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre."
                    ]),
                ],
                "attr" => [
                    'class' => 'form-control',
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
                
            ])
            ->add('submit', SubmitType::class, [
                "attr" => [
                    'class' => 'form-control btn form-control btn-outline-primary mt-3',
                ],
            ])        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
