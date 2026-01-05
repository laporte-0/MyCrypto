<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251117231547 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE crypto_asset ADD COLUMN image_filename VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__crypto_asset AS SELECT id, wallet_id, name, symbol, quantity FROM crypto_asset');
        $this->addSql('DROP TABLE crypto_asset');
        $this->addSql('CREATE TABLE crypto_asset (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, wallet_id INTEGER NOT NULL, name VARCHAR(255) NOT NULL, symbol VARCHAR(255) NOT NULL, quantity DOUBLE PRECISION NOT NULL, CONSTRAINT FK_14194A27712520F3 FOREIGN KEY (wallet_id) REFERENCES wallet (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO crypto_asset (id, wallet_id, name, symbol, quantity) SELECT id, wallet_id, name, symbol, quantity FROM __temp__crypto_asset');
        $this->addSql('DROP TABLE __temp__crypto_asset');
        $this->addSql('CREATE INDEX IDX_14194A27712520F3 ON crypto_asset (wallet_id)');
    }
}
