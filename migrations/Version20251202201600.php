<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Recreate plat table with optimized schema
 */
final class Version20251202201600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Recreate plat table with optimized schema';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE plat (
            id INT AUTO_INCREMENT NOT NULL, 
            name VARCHAR(255) NOT NULL, 
            description LONGTEXT NOT NULL, 
            prix NUMERIC(10, 2) NOT NULL, 
            categorie VARCHAR(255) NOT NULL, 
            image VARCHAR(255) DEFAULT NULL, 
            disponible TINYINT(1) DEFAULT 1 NOT NULL, 
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS plat');
    }
}
