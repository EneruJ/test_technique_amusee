<?php

namespace App\Form;

use App\Entity\Image;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ImageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('imageUrl', UrlType::class, [
                'label' => 'URL de l\'image',
                'attr' => [
                    'placeholder' => 'https://example.com/image.jpg',
                    'class' => 'form-control',
                ],
                'help' => 'Entrez l\'URL complète de l\'image',
            ])
            ->add('imageText', TextareaType::class, [
                'label' => 'Description de l\'image',
                'attr' => [
                    'placeholder' => 'Décrivez votre image...',
                    'class' => 'form-control',
                    'rows' => 4,
                ],
                'help' => 'Une brève description de l\'image',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Image::class,
        ]);
    }
}
