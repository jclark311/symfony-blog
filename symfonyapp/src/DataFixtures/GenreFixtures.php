<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Genre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class GenreFixtures extends Fixture
{
    /**
     * @var array<string, string>
     */
    private const GENRES = [
        'Action' => 'action',
        'Adventure' => 'adventure',
        'Animation' => 'animation',
        'Comedy' => 'comedy',
        'Crime' => 'crime',
        'Documentary' => 'documentary',
        'Drama' => 'drama',
        'Fantasy' => 'fantasy',
        'Horror' => 'horror',
        'Mystery' => 'mystery',
        'Romance' => 'romance',
        'Science Fiction' => 'science-fiction',
        'Thriller' => 'thriller',
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::GENRES as $name => $slug) {
            $genre = new Genre();
            $genre->setName($name);
            $genre->setSlug($slug);

            $manager->persist($genre);
        }

        $manager->flush();
    }
}
