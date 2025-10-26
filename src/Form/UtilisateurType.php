<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Regex;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('login', TextType::class, [
                "constraints" => [
                    new NotBlank(["message" => "Le login ne peut pas être vide."]),
                    new NotNull(["message" => "Le login est obligatoire."]),
                    new Length(
                        min: 4,
                        max: 20,
                        minMessage: "Le login doit contenir au moins 4 caractères.",
                        maxMessage: "Le login doit contenir au maximum 20 caractères."
                    )
                ],
                "attr" => [
                    'minlength' => 4, 'maxlength' => 20,
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre login'
                    ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])

            // Champ adresse email
            ->add('adresseEmail', EmailType::class, [
                "constraints" => [
                    new NotBlank(["message" => "L’adresse email est obligatoire."]),
                    new NotNull(["message" => "L’adresse email est obligatoire."]),
                    new Email([
                        "message" => "L’adresse email '{{ value }}' n’est pas valide."
                    ])
                ],
                "attr" => [
                    'class' => 'form-control is-invalid',
                    'placeholder' => 'patate@exemple.com'
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]

            ])

            // Champ mot de passe (non mappé)
            ->add('plainPassword', PasswordType::class, [
                "mapped" => false,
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
                    'minlength' => 8,
                    'maxlength' => 30,
                    'pattern' => '^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d\w\W]{8,30}$',
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre Mot de passe'
                ],
                "label" => "Mot de passe",
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])

            // Champ fichier photo profil (non mappé)
            ->add('fichierPhotoProfil', FileType::class, [
                "mapped" => false,
                "required" => false,
                "constraints" => [
                    new File([
                        "maxSize" => "10M",
                        "maxSizeMessage" => "Le fichier ne doit pas dépasser 10 Mo.",
                        "extensions" => ["jpg", "png"],
                        "extensionsMessage" => "Seuls les fichiers JPG et PNG sont autorisés."
                    ])
                ],
                "attr" => [
                    'accept' => '.jpg,.jpeg,.png', // <-- gère accept côté client
                    'class' => 'form-control'

                ]
                , "label" => "Photo de profil "


            ])

            ->add('inscription', SubmitType::class, [
                "label" => "S’inscrire"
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
