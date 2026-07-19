<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260718182727 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE movie_review ADD contains_spoilers TINYINT NOT NULL, ADD created_at DATETIME NOT NULL, ADD updated_at DATETIME NOT NULL, CHANGE director director VARCHAR(150) DEFAULT NULL, CHANGE release_year release_year INT DEFAULT NULL, CHANGE poster_url poster_url VARCHAR(500) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE movie_review DROP contains_spoilers, DROP created_at, DROP updated_at, CHANGE director director VARCHAR(255) NOT NULL, CHANGE release_year release_year DATETIME DEFAULT NULL, CHANGE poster_url poster_url VARCHAR(255) DEFAULT NULL');
    }
}
