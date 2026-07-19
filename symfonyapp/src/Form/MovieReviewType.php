<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\MovieReview;
use App\Entity\Genre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MovieReviewType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Blog post title',
                'attr' => [
                    'placeholder' => 'Why this movie deserves your attention',
                    'maxlength' => 255,
                    'autofocus' => true,
                ],
            ])
            ->add('movieTitle', TextType::class, [
                'label' => 'Movie title',
                'attr' => [
                    'placeholder' => 'Movie title',
                    'maxlength' => 255,
                ],
            ])
            ->add('director', TextType::class, [
                'label' => 'Director',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Director name',
                    'maxlength' => 150,
                ],
            ])
            ->add('releaseYear', IntegerType::class, [
                'label' => 'Release year',
                'required' => false,
                'attr' => [
                    'min' => 1888,
                    'max' => 2100,
                    'placeholder' => '2026',
                ],
            ])
            ->add('rating', ChoiceType::class, [
                'label' => 'Rating',
                'placeholder' => 'Choose a rating',
                'choices' => $this->getRatingChoices(),
            ])
            ->add('genres', EntityType::class, [
                'class' => Genre::class,
                'choice_label' => 'name',
                'label' => 'Genres',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'query_builder' => static function (
                    \App\Repository\GenreRepository $repository
                ) {
                    return $repository
                        ->createQueryBuilder('genre')
                        ->orderBy('genre.name', 'ASC');
                },
                'help' => 'Select every genre that applies to this movie.',
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Review',
                'attr' => [
                    'rows' => 14,
                    'placeholder' => 'Write your movie review...',
                ],
                'help' => 'Write at least 50 characters.',
            ])
            ->add('posterUrl', UrlType::class, [
                'label' => 'Poster image URL',
                'required' => false,
                'attr' => [
                    'placeholder' => 'https://example.com/poster.jpg',
                ],
            ])
            ->add('containsSpoilers', CheckboxType::class, [
                'label' => 'This review contains spoilers',
                'required' => false,
            ])
            ->add('published', CheckboxType::class, [
                'label' => 'Publish immediately',
                'required' => false,
                'help' => 'Leave unchecked to save this review as a draft.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MovieReview::class,
        ]);
    }

    /**
     * @return array<string, int>
     */
    private function getRatingChoices(): array
    {
        $choices = [];

        for ($rating = 10; $rating >= 1; --$rating) {
            $choices[sprintf('%d / 10', $rating)] = $rating;
        }

        return $choices;
    }
}
