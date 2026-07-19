<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MovieReviewRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MovieReviewRepository::class)]
#[ORM\HasLifecycleCallbacks]
class MovieReview
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Please enter a post title.')]
    #[Assert\Length(
        min: 5,
        max: 255,
        minMessage: 'The title must contain at least {{ limit }} characters.',
        maxMessage: 'The title cannot exceed {{ limit }} characters.'
    )]
    private string $title = '';

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Please enter the movie title.')]
    #[Assert\Length(max: 255)]
    private string $movieTitle = '';

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\Length(max: 150)]
    private ?string $director = null;

    /**
     * @var Collection<int, Genre>
     */
    #[ORM\ManyToMany(
        targetEntity: Genre::class,
        inversedBy: 'movieReviews'
    )]
    #[ORM\JoinTable(name: 'movie_review_genre')]
    private Collection $genres;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(
        min: 1888,
        max: 2100,
        notInRangeMessage: 'Enter a valid release year.'
    )]
    private ?int $releaseYear = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Please select a rating.')]
    #[Assert\Range(
        min: 1,
        max: 10,
        notInRangeMessage: 'The rating must be between {{ min }} and {{ max }}.'
    )]
    private int $rating = 5;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Please write your review.')]
    #[Assert\Length(
        min: 50,
        minMessage: 'The review must contain at least {{ limit }} characters.'
    )]
    private string $content = '';

    #[ORM\Column(length: 500, nullable: true)]
    #[Assert\Length(max: 500)]
    #[Assert\Url(message: 'Enter a valid poster URL.')]
    private ?string $posterUrl = null;

    #[ORM\Column]
    private bool $containsSpoilers = false;

    #[ORM\Column]
    private bool $published = false;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $now = new \DateTimeImmutable();

        $this->createdAt = $now;
        $this->updatedAt = $now;
        $this->genres = new ArrayCollection();
    }

    #[ORM\PreUpdate]
    public function updateTimestamp(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = trim($title);

        return $this;
    }

    public function getMovieTitle(): string
    {
        return $this->movieTitle;
    }

    public function setMovieTitle(string $movieTitle): self
    {
        $this->movieTitle = trim($movieTitle);

        return $this;
    }

    public function getDirector(): ?string
    {
        return $this->director;
    }

    public function setDirector(?string $director): self
    {
        $this->director = $director !== null ? trim($director) : null;

        return $this;
    }

    /**
     * @return Collection<int, Genre>
     */
    public function getGenres(): Collection
    {
        return $this->genres;
    }

    public function addGenre(Genre $genre): self
    {
        if (!$this->genres->contains($genre)) {
            $this->genres->add($genre);
        }

        return $this;
    }

    public function removeGenre(Genre $genre): self
    {
        $this->genres->removeElement($genre);

        return $this;
    }

    public function getReleaseYear(): ?int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(?int $releaseYear): self
    {
        $this->releaseYear = $releaseYear;

        return $this;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function setRating(int $rating): self
    {
        $this->rating = $rating;

        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = trim($content);

        return $this;
    }

    public function getPosterUrl(): ?string
    {
        return $this->posterUrl;
    }

    public function setPosterUrl(?string $posterUrl): self
    {
        $this->posterUrl = $posterUrl !== null ? trim($posterUrl) : null;

        return $this;
    }

    public function containsSpoilers(): bool
    {
        return $this->containsSpoilers;
    }

    public function setContainsSpoilers(bool $containsSpoilers): self
    {
        $this->containsSpoilers = $containsSpoilers;

        return $this;
    }

    public function isPublished(): bool
    {
        return $this->published;
    }

    public function setPublished(bool $published): self
    {
        $this->published = $published;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
