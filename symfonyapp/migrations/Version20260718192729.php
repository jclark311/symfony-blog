<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260718192729 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE genre (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, slug VARCHAR(120) NOT NULL, UNIQUE INDEX UNIQ_835033F85E237E06 (name), UNIQUE INDEX UNIQ_835033F8989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE movie_review_genre (movie_review_id INT NOT NULL, genre_id INT NOT NULL, INDEX IDX_B328FED0ADFB9F9D (movie_review_id), INDEX IDX_B328FED04296D31F (genre_id), PRIMARY KEY (movie_review_id, genre_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE movie_review_genre ADD CONSTRAINT FK_B328FED0ADFB9F9D FOREIGN KEY (movie_review_id) REFERENCES movie_review (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE movie_review_genre ADD CONSTRAINT FK_B328FED04296D31F FOREIGN KEY (genre_id) REFERENCES genre (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE movie_review_genre DROP FOREIGN KEY FK_B328FED0ADFB9F9D');
        $this->addSql('ALTER TABLE movie_review_genre DROP FOREIGN KEY FK_B328FED04296D31F');
        $this->addSql('DROP TABLE genre');
        $this->addSql('DROP TABLE movie_review_genre');
    }
}
