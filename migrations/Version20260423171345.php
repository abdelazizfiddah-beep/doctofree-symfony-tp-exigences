<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260423171345 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE medicament CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE dci dci VARCHAR(255) NOT NULL, CHANGE forme forme VARCHAR(100) NOT NULL, CHANGE dosage dosage VARCHAR(100) NOT NULL');
        $this->addSql('ALTER TABLE ordonnance CHANGE instructions instructions LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE patient DROP sexe, DROP adresse');
        $this->addSql('ALTER TABLE prescription CHANGE frequence frequence VARCHAR(100) NOT NULL');
        $this->addSql('ALTER TABLE specialite DROP description');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE medicament CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE dosage dosage VARCHAR(50) NOT NULL, CHANGE dci dci VARCHAR(100) NOT NULL, CHANGE forme forme VARCHAR(50) NOT NULL');
        $this->addSql('ALTER TABLE ordonnance CHANGE instructions instructions LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE patient ADD sexe VARCHAR(1) NOT NULL, ADD adresse VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE prescription CHANGE frequence frequence VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE specialite ADD description VARCHAR(255) DEFAULT NULL');
    }
}
