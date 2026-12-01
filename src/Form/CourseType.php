<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Level;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichFileType;
use Vich\UploaderBundle\Form\Type\VichImageType;


class CourseType extends AbstractType //ajoute un cours
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre',

            ])
            ->add('shortDescription', TextType::class, [
                'label' => 'Description courte',

            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description complète',
                'attr' => ['rows' => 8],

            ])
            ->add('price', NumberType::class, [
                'label' => 'Prix (€)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'min' => 0],

            ])
            ->add('duration', TextType::class, [
                'label' => 'Durée',
                'attr' => ['placeholder' => 'Ex : 12 heures']
            ])

            ->add('category', EntityType::class, [
                'label' => 'Catégorie',
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisis une catégorie',
            ])
            ->add('level', EntityType::class, [
                'label' => 'Niveau',
                'class' => Level::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisis un niveau',
            ])
            ->add('imageFile', VichImageType::class, [
                'label' => 'Image de la formation',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Supprimer l\'image',
                'image_uri' => true,
                'download_uri' => false,
                'asset_helper' => true,
            ])
            ->add('programFile', VichFileType::class, [
                'label' => 'Programme (PDF)',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Supprimer le PDF',
                'download_uri' => true,
                'asset_helper' => true,
            ])
            ->add('isPublished', CheckboxType::class, [
                'label' => 'Afficher sur le site',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Course::class]);
    }
}
