<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration pour ajouter les champs created_at et updated_at à la table image
 */
final class Version20251021000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les colonnes created_at et updated_at à la table image';
    }

    public function up(Schema $schema): void
    {
        // Ajout des colonnes created_at et updated_at
        $this->addSql('ALTER TABLE image ADD created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // Suppression des colonnes en cas de rollback
        $this->addSql('ALTER TABLE image DROP created_at, DROP updated_at');
    }
}
