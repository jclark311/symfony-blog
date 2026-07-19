<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\GenreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GenreRepository::class)]
#[ORM\Table(name: 'genre')]
#[UniqueEntity(fields: ['name'], message: 'This genre already exists.')]
#[UniqueEntity(fields: ['slug'], message: 'This genre slug already exists.')]
class Genre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    private string $name = '';

    #[ORM\Column(length: 120, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    private string $slug = '';

    /**
     * @var Collection<int, MovieReview>
     */
    #[ORM\ManyToMany(
        targetEntity: MovieReview::class,
        mappedBy: 'genres'
    )]
    private Collection $movieReviews;

    public function __construct()
    {
        $this->movieReviews = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->name;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = trim($name);

        return $this;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = trim($slug);

        return $this;
    }

    /**
     * @return Collection<int, MovieReview>
     */
    public function getMovieReviews(): Collection
    {
        return $this->movieReviews;
    }

    public function addMovieReview(MovieReview $movieReview): self
    {
        if (!$this->movieReviews->contains($movieReview)) {
            $this->movieReviews->add($movieReview);
            $movieReview->addGenre($this);
        }

        return $this;
    }

    public function removeMovieReview(MovieReview $movieReview): self
    {
        if ($this->movieReviews->removeElement($movieReview)) {
            $movieReview->removeGenre($this);
        }

        return $this;
    }
}
