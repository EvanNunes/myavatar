<?php

namespace App\Form;

use App\Entity\Interets;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class ProfilType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('login', TextType::class, [
                "attr" => [
                    'minlength' => 4, 'maxlength' => 20,
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre login'
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])
            ->add('photoProfil', FileType::class, [
                "required" => false,
                "mapped" => false,
                "constraints" => [
                    new File(maxSize : '10M', extensions : ['jpg', 'png'], maxSizeMessage: "L'image fait plus de 10mo", extensionsMessage: "fichier invalide")
                ],
                "attr" => [
                    'accept' => '.jpg,.jpeg,.png', // <-- gère accept côté client
                    'class' => 'form-control'

                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])
            ->add('aPropos', TextareaType::class,[
                'required' => false,
                "attr" => [
                    'minlength' => 4, 'maxlength' => 20,
                    'class' => 'form-control',
                    'placeholder' => 'Entrez votre login'
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])
            ->add('lieu', TextType::class, [
                "required" => false ,
                "attr" => [
                    'class' => 'form-control',
                ],
                "label_attr" => [
                    'class' => 'form-label',
                ]
            ])
            ->add('supprimerImage', CheckboxType::class, [
                'label' => 'Supprimer l’image',
                'required' => false,
                'mapped' => false,
                'data' => false,
                'attr' => [
                    'class' => 'form-check-input', // utile pour Bootstrap
                    'role' => 'switch', // active le style "switch" avec Bootstrap 5+
                ],
                'label_attr' => [
                    'class' => 'form-check-label',

                ]])
            ->add('submit', SubmitType::class, [
                "attr" => [
                    'class' => 'form-control btn form-control btn-outline-primary mt-3',
                ],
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
