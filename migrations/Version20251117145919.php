<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251117145919 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE portfolio_crypto_asset (portfolio_id INTEGER NOT NULL, crypto_asset_id INTEGER NOT NULL, PRIMARY KEY(portfolio_id, crypto_asset_id), CONSTRAINT FK_951965DCB96B5643 FOREIGN KEY (portfolio_id) REFERENCES portfolio (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_951965DC35BE9A0E FOREIGN KEY (crypto_asset_id) REFERENCES crypto_asset (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_951965DCB96B5643 ON portfolio_crypto_asset (portfolio_id)');
        $this->addSql('CREATE INDEX IDX_951965DC35BE9A0E ON portfolio_crypto_asset (crypto_asset_id)');
        $this->addSql('ALTER TABLE portfolio ADD COLUMN publiee BOOLEAN NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE portfolio_crypto_asset');
        $this->addSql('CREATE TEMPORARY TABLE __temp__portfolio AS SELECT id, createur_id, description FROM portfolio');
        $this->addSql('DROP TABLE portfolio');
        $this->addSql('CREATE TABLE portfolio (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, createur_id INTEGER NOT NULL, description VARCHAR(255) NOT NULL, CONSTRAINT FK_A9ED106273A201E5 FOREIGN KEY (createur_id) REFERENCES member (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO portfolio (id, createur_id, description) SELECT id, createur_id, description FROM __temp__portfolio');
        $this->addSql('DROP TABLE __temp__portfolio');
        $this->addSql('CREATE INDEX IDX_A9ED106273A201E5 ON portfolio (createur_id)');
    }
}
