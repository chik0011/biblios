<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Editor;
use App\Enum\BookStatus;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;


class BookType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre',
            ])
            ->add('isbn', TextType::class, [
                'label' => 'ISBN',
            ])
            ->add('cover', TextType::class, [
                'label' => 'Couverture',
            ])
            ->add('editedAt', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de parution'
            ])
            ->add('plot', TextareaType::class, [
                'label' => 'Synopsis',
            ])
            ->add('pageNumber', NumberType::class, [
                'label' => 'Nombre de pages',
                'scale' => 0,
                'attr' => ['min' => 1],
            ])
            ->add('status', EnumType::class, [
                'class' => BookStatus::class,
                'label' => 'Statut',
                'choice_label' => 'label',
                'expanded' => true,
                'multiple' => false,
                'attr' => ['class' => 'form-check-inline'],
                'required' => true,
                'placeholder' => 'Choisir un statut',
                'choice_value' => 'value',
                'choice_name' => 'label',
                'choice_translation_domain' => false,
                'label_attr' => ['class' => 'form-check-label'],
                'help' => 'Choisissez le statut du livre',
                'help_html' => true,
            ])
            ->add('editor', EntityType::class, [
                'class' => Editor::class,
                'choice_label' => 'name',
                'label' => 'Editeur',
                'required' => false,
            ])
            ->add('authors', EntityType::class, [
                'class' => Author::class,
                'choice_label' => 'name',
                'multiple' => true,
                'label' => 'Auteur',
                'by_reference' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}
